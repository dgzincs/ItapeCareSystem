<?php

namespace App\Controllers;

use App\Models\UserModel;
use Illuminate\Database\Capsule\Manager as Capsule;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (!empty($_SESSION['user_id'])) {
            \redirect('/'); exit;
        }

        \response()->render('auth.login');
    }

    public function login()
    {
        $email    = \request()->get('email');
        $password = \request()->get('password');

        if (!$email || !$password) {
            \response()->render('auth.login', ['error' => 'Preencha todos os campos.']);
            return;
        }

        $user = UserModel::verify($email, $password);

        if (!$user) {
            \response()->render('auth.login', ['error' => 'E-mail ou senha inválidos.']);
            return;
        }

        $_SESSION['user_id']         = $user->id;
        $_SESSION['user_name']       = $user->name;
        $_SESSION['user_role']       = $user->role;
        $_SESSION['paciente_id']     = $user->paciente_id;
        $_SESSION['profissional_id'] = $user->profissional_id;
        $_SESSION['terms_accepted']  = !empty($user->terms_accepted_at);

        // Usuário ainda não aceitou os termos → forçar aceite
        if (empty($user->terms_accepted_at)) {
            \redirect('/auth/terms'); exit;
        }

        \redirect('/');
    }

    public function logout()
    {
        // Limpa todos os dados de sessão da memória
        $_SESSION = [];
        session_unset();

        // Expira o cookie de sessão no browser
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(
                session_name(), '', time() - 42000,
                $p['path'], $p['domain'], $p['secure'], $p['httponly']
            );
        }

        // Destrói a sessão no servidor
        session_destroy();

        // Redireciona com header nativo (evita dependência de helpers do Leaf
        // que podem tentar acessar a sessão já destruída)
        header('Location: /auth/login', true, 302);
        exit;
    }

    // ── Termos de Privacidade ──────────────────────────────────────────────────

    /** Exibe os termos para usuários logados que ainda não aceitaram (forçado) */
    public function showTerms()
    {
        if (empty($_SESSION['user_id'])) {
            \redirect('/auth/login'); exit;
        }
        \response()->render('auth.terms', ['forcar' => true]);
    }

    /** Exibe os termos em modo leitura (sem forçar aceite — link aberto em nova aba) */
    public function viewTerms()
    {
        \response()->render('auth.terms', ['forcar' => false]);
    }

    /** Processa o aceite dos termos */
    public function acceptTerms()
    {
        \Leaf\Database::connect();

        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            \redirect('/auth/login'); exit;
        }

        $basicos          = \request()->get('aceite_dados_basicos');
        $saude            = \request()->get('aceite_dados_saude');
        $compartilhamento = \request()->get('aceite_compartilhamento');

        if (!$basicos || !$saude || !$compartilhamento) {
            \response()->render('auth.terms', [
                'forcar' => true,
                'error'  => 'Você precisa marcar todos os consentimentos obrigatórios para continuar.',
            ]);
            return;
        }

        // Garantir colunas de consentimento granular
        foreach ([
            "ALTER TABLE users ADD COLUMN terms_accepted_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_dados_basicos_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_dados_saude_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_compartilhamento_at TEXT",
        ] as $ddl) {
            try { Capsule::statement($ddl); } catch (\Exception $e) {}
        }

        Capsule::statement(
            "UPDATE users SET
                terms_accepted_at = datetime('now'),
                consent_dados_basicos_at = datetime('now'),
                consent_dados_saude_at = datetime('now'),
                consent_compartilhamento_at = datetime('now')
             WHERE id = ?",
            [$userId]
        );

        $_SESSION['terms_accepted'] = true;
        \redirect('/');
    }

    // ── Reset de Senha ─────────────────────────────────────────────────────────

    public function showForgotPassword()
    {
        if (!empty($_SESSION['user_id'])) { \redirect('/'); exit; }
        \response()->render('auth.forgot-password');
    }

    public function forgotPassword()
    {
        \Leaf\Database::connect();
        $email = trim(\request()->get('email') ?? '');

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            \response()->render('auth.forgot-password', ['error' => 'Informe um e-mail válido.']);
            return;
        }

        $user = Capsule::selectOne("SELECT id FROM users WHERE email = ? LIMIT 1", [$email]);

        // Sempre mostrar tela de sucesso (evita enumeração de e-mails)
        if ($user) {
            // Garantir tabela e coluna de token
            try {
                Capsule::statement(
                    "CREATE TABLE IF NOT EXISTS password_resets (
                        id         INTEGER PRIMARY KEY AUTOINCREMENT,
                        user_id    INTEGER NOT NULL,
                        token      TEXT NOT NULL,
                        expires_at TEXT NOT NULL,
                        used_at    TEXT
                    )"
                );
            } catch (\Exception $e) {}

            $token = bin2hex(random_bytes(24));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Invalidar tokens anteriores do mesmo usuário
            Capsule::statement("UPDATE password_resets SET used_at = datetime('now') WHERE user_id = ? AND used_at IS NULL", [$user->id]);
            Capsule::statement(
                "INSERT INTO password_resets (user_id, token, expires_at) VALUES (?, ?, ?)",
                [$user->id, $token, $expires]
            );

            // Como não há servidor de e-mail, exibir o token na tela (ambiente dev/TCC)
            \response()->render('auth.forgot-password', [
                'token_gerado' => $token,
                'email'        => $email,
            ]);
            return;
        }

        \response()->render('auth.forgot-password', ['enviado' => true]);
    }

    public function showResetPassword()
    {
        if (!empty($_SESSION['user_id'])) { \redirect('/'); exit; }
        $token = \request()->get('token') ?? '';
        \response()->render('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword()
    {
        \Leaf\Database::connect();
        $token   = \request()->get('token')    ?? '';
        $nova    = \request()->get('password') ?? '';
        $confirm = \request()->get('password_confirmation') ?? '';

        if (!$token) {
            \response()->render('auth.reset-password', ['error' => 'Token inválido ou expirado.', 'token' => '']);
            return;
        }
        if (strlen($nova) < 8) {
            \response()->render('auth.reset-password', ['error' => 'A senha deve ter pelo menos 8 caracteres.', 'token' => $token]);
            return;
        }
        if ($nova !== $confirm) {
            \response()->render('auth.reset-password', ['error' => 'As senhas não conferem.', 'token' => $token]);
            return;
        }

        $reset = Capsule::selectOne(
            "SELECT * FROM password_resets WHERE token = ? AND used_at IS NULL AND expires_at > datetime('now') LIMIT 1",
            [$token]
        );

        if (!$reset) {
            \response()->render('auth.reset-password', ['error' => 'Token inválido ou expirado. Solicite um novo.', 'token' => $token]);
            return;
        }

        Capsule::statement(
            "UPDATE users SET password = ? WHERE id = ?",
            [password_hash($nova, PASSWORD_DEFAULT), $reset->user_id]
        );
        Capsule::statement(
            "UPDATE password_resets SET used_at = datetime('now') WHERE id = ?",
            [$reset->id]
        );

        \response()->render('auth.login', ['success' => 'Senha redefinida com sucesso! Faça login.']);
    }

    // ── Registro ───────────────────────────────────────────────────────────────

    public function showRegister()
    {
        if (!empty($_SESSION['user_id'])) {
            \redirect('/'); exit;
        }

        \response()->render('auth.register');
    }

    public function register()
    {
        \Leaf\Database::connect();

        $role  = \request()->get('role');
        $name  = trim(\request()->get('name') ?? '');
        $email = trim(\request()->get('email') ?? '');
        $cpf   = preg_replace('/\D/', '', \request()->get('cpf') ?? '');
        $pass  = \request()->get('password') ?? '';
        $conf  = \request()->get('password_confirmation') ?? '';
        $crm   = trim(\request()->get('crm') ?? '');

        $old = [
            'name'            => $name,
            'email'           => $email,
            'cpf'             => \request()->get('cpf'),
            'role'            => $role,
            'data_nascimento' => \request()->get('data_nascimento'),
            'sexo'            => \request()->get('sexo'),
            'crm'             => $crm,
        ];

        $fail = function (string $msg) use ($old) {
            \response()->render('auth.register', array_merge($old, ['error' => $msg]));
        };

        // ── Validações básicas ──────────────────────────────────────────────────
        if (!\request()->get('aceite_dados_basicos') ||
            !\request()->get('aceite_dados_saude') ||
            !\request()->get('aceite_compartilhamento')) {
            $fail('Você precisa marcar todos os consentimentos obrigatórios para criar uma conta.');
            return;
        }

        if (!in_array($role, ['paciente', 'medico'])) {
            $fail('Selecione um tipo de conta válido.');
            return;
        }

        if (!$name || !$email || !$pass) {
            $fail('Preencha todos os campos obrigatórios.');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $fail('E-mail inválido.');
            return;
        }

        if (strlen($pass) < 8) {
            $fail('A senha deve ter pelo menos 8 caracteres.');
            return;
        }

        if ($pass !== $conf) {
            $fail('As senhas não conferem.');
            return;
        }

        // ── Validação de CPF ───────────────────────────────────────────────────
        if (!$this->validarCpf($cpf)) {
            $fail('CPF inválido. Verifique os dígitos informados.');
            return;
        }

        // ── Validação de CRM (médico) ──────────────────────────────────────────
        if ($role === 'medico') {
            if (!$crm || !preg_match('/^\d{1,6}\/(AC|AL|AM|AP|BA|CE|DF|ES|GO|MA|MG|MS|MT|PA|PB|PE|PI|PR|RJ|RN|RO|RR|RS|SC|SE|SP|TO)$/', $crm)) {
                $fail('CRM inválido. Use o formato: número/UF (ex: 123456/SP).');
                return;
            }
        }

        // ── Unicidade de e-mail e CPF ──────────────────────────────────────────
        $emailExiste = Capsule::selectOne("SELECT id FROM users WHERE email = ? LIMIT 1", [$email]);
        if ($emailExiste) {
            $fail('Este e-mail já está cadastrado.');
            return;
        }

        $cpfExisteUser = Capsule::selectOne("SELECT id FROM users WHERE cpf = ? LIMIT 1", [$cpf]);
        if ($cpfExisteUser) {
            $fail('Este CPF já está associado a uma conta.');
            return;
        }

        // ── Garantir colunas extras na tabela users ────────────────────────────
        foreach ([
            "ALTER TABLE users ADD COLUMN crm TEXT",
            "ALTER TABLE users ADD COLUMN terms_accepted_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_dados_basicos_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_dados_saude_at TEXT",
            "ALTER TABLE users ADD COLUMN consent_compartilhamento_at TEXT",
        ] as $ddl) {
            try { Capsule::statement($ddl); } catch (\Exception $e) {}
        }

        $hashed  = password_hash($pass, PASSWORD_DEFAULT);
        $termsAt = date('Y-m-d H:i:s');

        // ── Criar conta ────────────────────────────────────────────────────────
        if ($role === 'paciente') {
            $cpfExistePac = Capsule::selectOne("SELECT id FROM pacientes WHERE cpf = ? LIMIT 1", [$cpf]);
            if ($cpfExistePac) {
                $pacienteId = $cpfExistePac->id;
            } else {
                Capsule::statement(
                    "INSERT INTO pacientes (nome, cpf, data_nascimento, sexo) VALUES (?, ?, ?, ?)",
                    [$name, $cpf, \request()->get('data_nascimento') ?: null, \request()->get('sexo') ?: null]
                );
                $pacienteId = Capsule::getPdo()->lastInsertId();
            }

            Capsule::statement(
                "INSERT INTO users (name, email, cpf, password, role, paciente_id, terms_accepted_at,
                    consent_dados_basicos_at, consent_dados_saude_at, consent_compartilhamento_at)
                 VALUES (?, ?, ?, ?, 'paciente', ?, ?, ?, ?, ?)",
                [$name, $email, $cpf, $hashed, $pacienteId,
                 $termsAt, $termsAt, $termsAt, $termsAt]
            );
            $userId         = Capsule::getPdo()->lastInsertId();
            $profissionalId = null;

        } else {
            $profRow        = Capsule::selectOne("SELECT id FROM profissionais WHERE cpf = ? LIMIT 1", [$cpf]);
            $profissionalId = $profRow ? $profRow->id : null;

            Capsule::statement(
                "INSERT INTO users (name, email, cpf, crm, password, role, profissional_id, terms_accepted_at,
                    consent_dados_basicos_at, consent_dados_saude_at, consent_compartilhamento_at)
                 VALUES (?, ?, ?, ?, ?, 'medico', ?, ?, ?, ?, ?)",
                [$name, $email, $cpf, $crm, $hashed, $profissionalId,
                 $termsAt, $termsAt, $termsAt, $termsAt]
            );
            $userId     = Capsule::getPdo()->lastInsertId();
            $pacienteId = null;

            if ($profissionalId) {
                try {
                    Capsule::statement("UPDATE profissionais SET user_id = ? WHERE id = ?", [$userId, $profissionalId]);
                } catch (\Exception $e) {}
            }
        }

        // ── Iniciar sessão ─────────────────────────────────────────────────────
        $_SESSION['user_id']         = $userId;
        $_SESSION['user_name']       = $name;
        $_SESSION['user_role']       = $role;
        $_SESSION['paciente_id']     = $pacienteId ?? null;
        $_SESSION['profissional_id'] = $profissionalId ?? null;
        $_SESSION['terms_accepted']  = true;

        \redirect('/');
    }

    // ── CPF: algoritmo de dígitos verificadores ────────────────────────────────
    private function validarCpf(string $cpf): bool
    {
        if (strlen($cpf) !== 11) return false;
        if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;

        $soma = 0;
        for ($i = 0; $i < 9; $i++) $soma += (int)$cpf[$i] * (10 - $i);
        $r1 = $soma % 11;
        $d1 = $r1 < 2 ? 0 : 11 - $r1;
        if ((int)$cpf[9] !== $d1) return false;

        $soma = 0;
        for ($i = 0; $i < 10; $i++) $soma += (int)$cpf[$i] * (11 - $i);
        $r2 = $soma % 11;
        $d2 = $r2 < 2 ? 0 : 11 - $r2;
        return (int)$cpf[10] === $d2;
    }
}
