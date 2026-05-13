<?php

namespace App\Controllers;

use Illuminate\Database\Capsule\Manager as Capsule;

// Garante que o Capsule (Eloquent) esteja inicializado
\Leaf\Database::connect();

class AppController extends Controller
{
    // ── Middleware: executado pelo Leaf antes de qualquer action ──────────────

    public function __middleware(string $method, array $params): bool|null
    {
        if (empty($_SESSION['user_id'])) {
            \redirect('/auth/login'); exit;
        }
        if (empty($_SESSION['terms_accepted'])) {
            \redirect('/auth/terms'); exit;
        }
        return null;
    }

    // ── helpers ────────────────────────────────────────────────────────────────

    private function query(string $sql, array $bindings = []): array
    {
        return Capsule::select($sql, $bindings);
    }

    private function scalar(string $sql, array $bindings = []): mixed
    {
        $row = Capsule::selectOne($sql, $bindings);
        return $row ? array_values((array) $row)[0] : 0;
    }

    /** Lê um valor da tabela configuracoes (key/value) */
    private function getSetting(string $key, mixed $default = null): mixed
    {
        try {
            Capsule::statement(
                "CREATE TABLE IF NOT EXISTS configuracoes (
                    chave TEXT PRIMARY KEY,
                    valor TEXT NOT NULL,
                    atualizado_em TEXT
                )"
            );
            $row = Capsule::selectOne("SELECT valor FROM configuracoes WHERE chave = ? LIMIT 1", [$key]);
            return $row ? $row->valor : $default;
        } catch (\Exception $e) {
            return $default;
        }
    }

    public function updateVacinacao()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $valor = (float)($_POST['valor'] ?? 0);
        $valor = max(0, min(100, $valor));

        try {
            Capsule::statement(
                "CREATE TABLE IF NOT EXISTS configuracoes (chave TEXT PRIMARY KEY, valor TEXT NOT NULL, atualizado_em TEXT)"
            );
            Capsule::statement(
                "INSERT INTO configuracoes (chave, valor, atualizado_em) VALUES ('cobertura_vacinacao', ?, datetime('now'))
                 ON CONFLICT(chave) DO UPDATE SET valor = excluded.valor, atualizado_em = excluded.atualizado_em",
                [(string)$valor]
            );
        } catch (\Exception $e) {
            // fallback: delete + insert
            try {
                Capsule::statement("DELETE FROM configuracoes WHERE chave = 'cobertura_vacinacao'");
                Capsule::statement(
                    "INSERT INTO configuracoes (chave, valor, atualizado_em) VALUES ('cobertura_vacinacao', ?, datetime('now'))",
                    [(string)$valor]
                );
            } catch (\Exception $e2) {}
        }

        $this->redirectBack('/', 'Cobertura de vacinação atualizada para ' . $valor . '%.');
    }

    /** Mascara CPF: 567.890.123-45 → 567.***.***-45 */
    public static function mascarCpf(?string $cpf): string
    {
        if (!$cpf) return '—';
        $d = preg_replace('/\D/', '', $cpf);
        if (strlen($d) === 11) {
            return substr($d, 0, 3) . '.***.***-' . substr($d, 9, 2);
        }
        return $cpf;
    }

    /** Mascara Cartão SUS: 700 0000 0000 005 → 700 **** **** 005 */
    public static function mascarSus(?string $sus): string
    {
        if (!$sus) return '—';
        $d = preg_replace('/\D/', '', $sus);
        if (strlen($d) >= 12) {
            return substr($d, 0, 3) . ' **** **** ' . substr($d, -3);
        }
        return $sus;
    }

    /** Grava entrada no log de auditoria */
    private function audit(string $acao, string $tabela, int $registroId, ?string $detalhes = null): void
    {
        // Garantir tabela e coluna detalhes na primeira execução
        try {
            Capsule::statement(
                "CREATE TABLE IF NOT EXISTS audit_logs (
                    id          INTEGER PRIMARY KEY AUTOINCREMENT,
                    user_id     INTEGER,
                    acao        TEXT NOT NULL,
                    tabela      TEXT NOT NULL,
                    registro_id INTEGER NOT NULL,
                    detalhes    TEXT,
                    ip          TEXT,
                    created_at  TEXT NOT NULL
                )"
            );
        } catch (\Exception $e) {}
        try { Capsule::statement("ALTER TABLE audit_logs ADD COLUMN detalhes TEXT"); } catch (\Exception $e) {}
        try {
            Capsule::statement(
                "INSERT INTO audit_logs (user_id, acao, tabela, registro_id, detalhes, ip, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, datetime('now'))",
                [($_SESSION['user_id'] ?? null), $acao, $tabela, $registroId, $detalhes,
                 $_SERVER['REMOTE_ADDR'] ?? '']
            );
        } catch (\Exception $e) {}
    }

    /** Garante colunas resultado e sintomas na tabela consultas */
    private function ensureConsultaCols(): void
    {
        try { Capsule::statement("ALTER TABLE consultas ADD COLUMN resultado TEXT"); } catch (\Exception $e) {}
        try { Capsule::statement("ALTER TABLE consultas ADD COLUMN sintomas TEXT"); } catch (\Exception $e) {}
        try { Capsule::statement("ALTER TABLE consultas ADD COLUMN realizado_em TEXT"); } catch (\Exception $e) {}
    }

    // ── Dashboard ──────────────────────────────────────────────────────────────

    public function index()
    {
        $totalEstabelecimentos  = $this->scalar('SELECT COUNT(*) FROM estabelecimentos');
        $gestaoMunicipal        = $this->scalar("SELECT COUNT(*) FROM estabelecimentos WHERE gestao = 'MUNICIPAL'");
        $profissionaisAtivos    = $this->scalar("SELECT COUNT(*) FROM profissionais WHERE ativo = 1");
        $casosAtivos            = $this->scalar("SELECT COALESCE(SUM(casos_ativos),0) FROM doencas WHERE nome = 'Dengue'");
        $leitosTotal            = $this->scalar('SELECT COALESCE(SUM(total),0) FROM leitos');
        $leitosOcupados         = $this->scalar('SELECT COALESCE(SUM(ocupados),0) FROM leitos');
        $leitosDisponiveis      = $leitosTotal - $leitosOcupados;
        $atendimentosMes        = $this->scalar("SELECT COUNT(*) FROM consultas WHERE strftime('%Y-%m', data) = strftime('%Y-%m', 'now')");
        $coberturaVacinacao     = (float)$this->getSetting('cobertura_vacinacao', 72);

        $estabelecimentos = $this->query('SELECT id, nome, cnes, tipo_estabelecimento AS tipo, gestao, atualizado_em FROM estabelecimentos LIMIT 5');

        $focos = $this->query("SELECT lat, lng, tipo FROM focos WHERE status = 'Ativo'");
        $focosJson = json_encode($focos);

        // dados para gráfico de atendimentos por especialidade
        $atendPorEsp = $this->query('SELECT especialidade, COUNT(*) as total FROM consultas GROUP BY especialidade ORDER BY total DESC LIMIT 6');
        $espLabels = json_encode(array_column($atendPorEsp, 'especialidade'));
        $espData   = json_encode(array_column($atendPorEsp, 'total'));

        // Solicitações de exclusão pendentes (apenas gestor vê)
        $exclusoesPendentes = 0;
        if (($_SESSION['user_role'] ?? null) === 'gestor') {
            try {
                $exclusoesPendentes = $this->scalar(
                    "SELECT COUNT(*) FROM users WHERE exclusao_solicitada_at IS NOT NULL"
                );
            } catch (\Exception $e) {}
        }

        \response()->render('components.dashboard', compact(
            'totalEstabelecimentos', 'gestaoMunicipal', 'profissionaisAtivos',
            'casosAtivos', 'leitosDisponiveis', 'atendimentosMes', 'coberturaVacinacao',
            'estabelecimentos', 'focosJson', 'espLabels', 'espData', 'exclusoesPendentes'
        ));
    }

    // ── Relatórios ─────────────────────────────────────────────────────────────

    public function reports()
    {
        $dataInicio = \request()->get('data_inicio') ?? date('Y-m-01');
        $dataFim    = \request()->get('data_fim')    ?? date('Y-m-t');
        $tipo       = \request()->get('tipo')        ?? 'Todos';

        $where = "WHERE c.data BETWEEN ? AND ?";
        $bindings = [$dataInicio . ' 00:00:00', $dataFim . ' 23:59:59'];

        if ($tipo !== 'Todos') {
            $where .= " AND c.especialidade = ?";
            $bindings[] = $tipo;
        }

        $totalConsultas  = $this->scalar("SELECT COUNT(*) FROM consultas c $where", $bindings);
        $confirmadas     = $this->scalar("SELECT COUNT(*) FROM consultas c $where AND c.status = 'Confirmado'", $bindings);
        $canceladas      = $this->scalar("SELECT COUNT(*) FROM consultas c $where AND c.status = 'Cancelado'", $bindings);

        $evolucao = $this->query(
            "SELECT strftime('%d/%m', c.data) as dia, COUNT(*) as total FROM consultas c $where GROUP BY dia ORDER BY c.data ASC LIMIT 30",
            $bindings
        );

        $porTipo = $this->query(
            "SELECT c.especialidade, COUNT(*) as total FROM consultas c $where GROUP BY c.especialidade ORDER BY total DESC LIMIT 8",
            $bindings
        );

        $consultas = $this->query(
            "SELECT c.data, c.especialidade, c.status, p.nome as paciente, e.nome as unidade
             FROM consultas c
             LEFT JOIN pacientes p ON p.id = c.paciente_id
             LEFT JOIN estabelecimentos e ON e.id = c.estabelecimento_id
             $where ORDER BY c.data DESC LIMIT 20",
            $bindings
        );

        $evolucaoLabels = json_encode(array_column($evolucao, 'dia'));
        $evolucaoData   = json_encode(array_column($evolucao, 'total'));
        $tipoLabels     = json_encode(array_column($porTipo, 'especialidade'));
        $tipoData       = json_encode(array_column($porTipo, 'total'));

        \response()->render('components.reports', compact(
            'totalConsultas', 'confirmadas', 'canceladas', 'consultas',
            'evolucaoLabels', 'evolucaoData', 'tipoLabels', 'tipoData',
            'dataInicio', 'dataFim', 'tipo'
        ));
    }

    // ── Indicadores SUS ────────────────────────────────────────────────────────

    public function indicators()
    {
        $pop = 170000; // população estimada Itapetininga

        $dengue       = $this->scalar("SELECT COALESCE(SUM(casos_ativos),0) FROM doencas WHERE nome = 'Dengue'");
        $leitosTotal  = $this->scalar('SELECT COALESCE(SUM(total),0) FROM leitos');
        $leitosOcup   = $this->scalar('SELECT COALESCE(SUM(ocupados),0) FROM leitos');
        $atendDia     = $this->scalar("SELECT COUNT(*) FROM consultas WHERE date(data) = date('now')");
        $profissionais = $this->scalar('SELECT COUNT(*) FROM profissionais WHERE ativo = 1');
        $pacientes    = $this->scalar('SELECT COUNT(*) FROM pacientes');

        $incidenciaDengue    = $leitosTotal > 0 ? round($dengue / $pop * 1000, 1) : 0;
        $taxaOcupacao        = $leitosTotal > 0 ? round($leitosOcup / $leitosTotal * 100, 1) : 0;
        $pacPorProf          = $profissionais > 0 ? round($pacientes / $profissionais, 1) : 0;

        // tendência de casos (últimos 7 dias)
        $tendencia = $this->query(
            "SELECT date(data) as dia, COUNT(*) as total FROM consultas WHERE data >= date('now', '-7 days') GROUP BY dia ORDER BY dia ASC"
        );
        $tendLabels = json_encode(array_column($tendencia, 'dia'));
        $tendData   = json_encode(array_column($tendencia, 'total'));

        // comparação por unidade
        $porUnidade = $this->query(
            "SELECT e.nome, COUNT(*) as total FROM consultas c LEFT JOIN estabelecimentos e ON e.id = c.estabelecimento_id GROUP BY c.estabelecimento_id ORDER BY total DESC LIMIT 6"
        );
        $unidLabels = json_encode(array_column($porUnidade, 'nome'));
        $unidData   = json_encode(array_column($porUnidade, 'total'));

        // regiões (bairros) com mais casos
        $regioes = $this->query(
            "SELECT p.bairro as regiao, COUNT(*) as casos FROM consultas c LEFT JOIN pacientes p ON p.id = c.paciente_id WHERE p.bairro IS NOT NULL GROUP BY p.bairro ORDER BY casos DESC LIMIT 5"
        );

        \response()->render('components.indicators', compact(
            'incidenciaDengue', 'taxaOcupacao', 'atendDia', 'pacPorProf',
            'tendLabels', 'tendData', 'unidLabels', 'unidData', 'regioes'
        ));
    }

    // ── Estabelecimentos ───────────────────────────────────────────────────────

    public function establishments()
    {
        $sessionRole = $_SESSION['user_role'] ?? null;
        $busca  = \request()->get('busca')  ?? '';
        $gestao = \request()->get('gestao') ?? 'Todos';

        $where    = 'WHERE 1=1';
        $bindings = [];

        if ($busca) {
            $where .= " AND (nome LIKE ? OR cnes LIKE ?)";
            $bindings[] = "%$busca%";
            $bindings[] = "%$busca%";
        }

        if ($gestao !== 'Todos') {
            $where .= " AND gestao = ?";
            $bindings[] = strtoupper($gestao);
        }

        $estabelecimentos = $this->query("SELECT * FROM estabelecimentos $where ORDER BY nome ASC", $bindings);
        $total = count($estabelecimentos);

        // Lista de todas as especialidades para o checklist dos modais
        $especialidadesLista = $this->query("SELECT * FROM especialidades ORDER BY nome ASC");

        // Especialidades já vinculadas por estabelecimento (pivot)
        $pivots = $this->query("SELECT * FROM estabelecimento_especialidades");
        $estabEspIds = []; // [estabelecimento_id => [especialidade_id, ...]]
        foreach ($pivots as $p) {
            $estabEspIds[$p->estabelecimento_id][] = $p->especialidade_id;
        }

        // Contagem de profissionais ativos por (estabelecimento_id, especialidade_nome)
        $profCounts = $this->query(
            "SELECT estabelecimento_id, especialidade, COUNT(*) as total
             FROM profissionais WHERE ativo = 1
             GROUP BY estabelecimento_id, especialidade"
        );
        $profCountMap = []; // [estabelecimento_id][especialidade] = count
        foreach ($profCounts as $pc) {
            $profCountMap[$pc->estabelecimento_id][$pc->especialidade] = $pc->total;
        }

        \response()->render('components.establishments', compact(
            'estabelecimentos', 'total', 'busca', 'gestao',
            'especialidadesLista', 'estabEspIds', 'profCountMap', 'sessionRole'
        ));
    }

    // ── Equipamentos ───────────────────────────────────────────────────────────

    public function equipaments()
    {
        $sessionRole = $_SESSION['user_role'] ?? null;
        $tipo = \request()->get('tipo') ?? 'Todos';

        $where    = $tipo !== 'Todos' ? "WHERE eq.tipo = ?" : "WHERE 1=1";
        $bindings = $tipo !== 'Todos' ? [$tipo] : [];

        $totalEq       = $this->scalar("SELECT SUM(quantidade) FROM equipamentos eq $where", $bindings);
        $totalEmUso    = $this->scalar("SELECT SUM(em_uso) FROM equipamentos eq $where", $bindings);
        $susWhere = $tipo !== 'Todos' ? "WHERE eq.tipo = ? AND eq.sus = 1" : "WHERE eq.sus = 1";
        $totalSus      = $this->scalar("SELECT SUM(quantidade) FROM equipamentos eq $susWhere", $bindings);
        $totalUnidades = $this->scalar("SELECT COUNT(DISTINCT estabelecimento_id) FROM equipamentos eq $where", $bindings);

        $porTipo = $this->query(
            "SELECT eq.tipo, SUM(eq.quantidade) as existentes, SUM(eq.em_uso) as em_uso,
                    SUM(CASE WHEN eq.sus = 1 THEN eq.quantidade ELSE 0 END) as sus
             FROM equipamentos eq $where GROUP BY eq.tipo ORDER BY existentes DESC",
            $bindings
        );

        $porEstabelecimento = $this->query(
            "SELECT e.id as estabelecimento_id, e.cnes, e.nome as estabelecimento,
                    SUM(eq.quantidade) as existentes, SUM(eq.em_uso) as em_uso
             FROM equipamentos eq
             LEFT JOIN estabelecimentos e ON e.id = eq.estabelecimento_id
             $where
             GROUP BY eq.estabelecimento_id ORDER BY existentes DESC",
            $bindings
        );

        $tipos = $this->query("SELECT DISTINCT tipo FROM equipamentos ORDER BY tipo ASC");

        $equipamentosLista = $this->query(
            "SELECT eq.id, eq.estabelecimento_id, eq.nome, eq.tipo, eq.quantidade, eq.em_uso, eq.sus,
                    e.nome as estabelecimento_nome
             FROM equipamentos eq
             LEFT JOIN estabelecimentos e ON e.id = eq.estabelecimento_id
             ORDER BY e.nome ASC, eq.tipo ASC"
        );

        $estabelecimentos = $this->query("SELECT id, nome FROM estabelecimentos ORDER BY nome ASC");

        \response()->render('components.equipaments', compact(
            'totalEq', 'totalEmUso', 'totalSus', 'totalUnidades',
            'porTipo', 'porEstabelecimento', 'tipos', 'tipo',
            'equipamentosLista', 'estabelecimentos', 'sessionRole'
        ));
    }

    // ── Pacientes (gestor only) ────────────────────────────────────────────────

    public function pacientes()
    {
        $role   = ($_SESSION['user_role'] ?? null);
        $profId = ($_SESSION['profissional_id'] ?? null);

        // Paciente não acessa listagem (LGPD) — vai ao próprio perfil
        if ($role === 'paciente') { \redirect('/perfil'); exit; }

        // Qualquer outro role não reconhecido
        if (!in_array($role, ['gestor', 'medico'])) { \redirect('/'); exit; }

        $busca   = \request()->get('busca') ?? '';
        $page    = max(1, (int)(\request()->get('page') ?? 1));
        $perPage = 15;
        $offset  = ($page - 1) * $perPage;

        if ($role === 'medico') {
            // Médico vê apenas pacientes com quem teve consulta (LGPD)
            $baseWhere    = "WHERE c.profissional_id = ?";
            $baseBindings = [$profId];

            if ($busca) {
                $baseWhere    .= " AND (p.nome LIKE ? OR p.cpf LIKE ?)";
                $baseBindings[] = "%$busca%";
                $baseBindings[] = "%$busca%";
            }

            $total = $this->scalar(
                "SELECT COUNT(DISTINCT p.id) FROM pacientes p
                 INNER JOIN consultas c ON c.paciente_id = p.id
                 $baseWhere",
                $baseBindings
            );

            $pacientes = $this->query(
                "SELECT p.*, MAX(c.data) as ultima_consulta
                 FROM pacientes p
                 INNER JOIN consultas c ON c.paciente_id = p.id
                 $baseWhere
                 GROUP BY p.id ORDER BY p.nome ASC
                 LIMIT $perPage OFFSET $offset",
                $baseBindings
            );
        } else {
            // Gestor vê todos
            $where    = "WHERE 1=1";
            $bindings = [];

            if ($busca) {
                $where    .= " AND (p.nome LIKE ? OR p.cpf LIKE ? OR p.cartao_sus LIKE ?)";
                $bindings[] = "%$busca%";
                $bindings[] = "%$busca%";
                $bindings[] = "%$busca%";
            }

            $total = $this->scalar("SELECT COUNT(*) FROM pacientes p $where", $bindings);

            $pacientes = $this->query(
                "SELECT p.*, MAX(c.data) as ultima_consulta
                 FROM pacientes p
                 LEFT JOIN consultas c ON c.paciente_id = p.id
                 $where GROUP BY p.id ORDER BY p.nome ASC
                 LIMIT $perPage OFFSET $offset",
                $bindings
            );
        }

        $totalPages = max(1, (int)ceil($total / $perPage));

        \response()->render('components.pacientes', compact('pacientes', 'busca', 'page', 'totalPages', 'total', 'role'));
    }

    // ── Consultas ──────────────────────────────────────────────────────────────

    public function consultas()
    {
        $this->ensureConsultaCols();
        $role     = ($_SESSION['user_role'] ?? null);
        $where    = "WHERE 1=1";
        $bindings = [];

        if ($role === 'paciente') {
            $where    = "WHERE c.paciente_id = ?";
            $bindings = [($_SESSION['paciente_id'] ?? null)];
        } elseif ($role === 'medico') {
            // Médico vê suas consultas + solicitações não atribuídas da sua especialidade/estabelecimento
            $profId = (int)($_SESSION['profissional_id'] ?? 0);
            $where  = "WHERE (
                c.profissional_id = ?
                OR (
                    c.profissional_id IS NULL
                    AND EXISTS (
                        SELECT 1 FROM profissional_especialidades pe
                        JOIN especialidades e ON e.id = pe.especialidade_id
                        WHERE pe.profissional_id = ? AND e.nome = c.especialidade
                    )
                    AND EXISTS (
                        SELECT 1 FROM profissional_estabelecimentos pest
                        WHERE pest.profissional_id = ? AND pest.estabelecimento_id = c.estabelecimento_id AND pest.ativo = 1
                    )
                )
            )";
            $bindings = [$profId, $profId, $profId];
        }

        $status        = \request()->get('status')        ?? 'Todos';
        $especialidade = \request()->get('especialidade') ?? 'Todos';

        if ($status !== 'Todos') {
            $where .= " AND c.status = ?";
            $bindings[] = $status;
        }
        if ($role !== 'medico' && $especialidade !== 'Todos') {
            $where .= " AND c.especialidade = ?";
            $bindings[] = $especialidade;
        }

        $page    = max(1, (int)(\request()->get('page') ?? 1));
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;

        $total = $this->scalar("SELECT COUNT(*) FROM consultas c $where", $bindings);

        $consultas = $this->query(
            "SELECT c.*, p.nome as paciente, pr.nome as profissional, e.nome as unidade
             FROM consultas c
             LEFT JOIN pacientes p ON p.id = c.paciente_id
             LEFT JOIN profissionais pr ON pr.id = c.profissional_id
             LEFT JOIN estabelecimentos e ON e.id = c.estabelecimento_id
             $where ORDER BY c.data DESC LIMIT $perPage OFFSET $offset",
            $bindings
        );

        $totalPages = max(1, (int)ceil($total / $perPage));

        $especialidades        = $this->query("SELECT DISTINCT especialidade FROM consultas ORDER BY especialidade ASC");
        $especialidadesLista   = $this->query("SELECT id, nome FROM especialidades WHERE nome != 'teste' ORDER BY nome ASC");
        $profissionaisLista    = $this->query("SELECT id, nome FROM profissionais WHERE ativo = 1 ORDER BY nome ASC");
        $estabelecimentosLista = $this->query("SELECT id, nome FROM estabelecimentos ORDER BY nome ASC");

        // Médico não recebe lista global de pacientes (LGPD #2)
        // Gestor recebe apenas para o modal de edição completa
        $pacientesLista = ($role === 'gestor')
            ? $this->query("SELECT id, nome FROM pacientes ORDER BY nome ASC")
            : [];

        \response()->render('components.consultas', compact(
            'consultas', 'status', 'especialidade', 'especialidades', 'especialidadesLista',
            'pacientesLista', 'profissionaisLista', 'estabelecimentosLista',
            'page', 'totalPages', 'total'
        ));
    }

    // ── Profissionais ──────────────────────────────────────────────────────────

    public function profissionais()
    {
        $especialidade = \request()->get('especialidade') ?? 'Todos';
        $estab         = \request()->get('estabelecimento') ?? 'Todos';

        // Filtros baseados nas pivot tables
        $where    = "WHERE 1=1";
        $bindings = [];

        if ($especialidade !== 'Todos') {
            $where .= " AND EXISTS (SELECT 1 FROM profissional_especialidades pe2 JOIN especialidades e2 ON e2.id = pe2.especialidade_id WHERE pe2.profissional_id = pr.id AND e2.nome = ?)";
            $bindings[] = $especialidade;
        }
        if ($estab !== 'Todos') {
            $where .= " AND EXISTS (SELECT 1 FROM profissional_estabelecimentos pest2 WHERE pest2.profissional_id = pr.id AND pest2.estabelecimento_id = ? AND pest2.ativo = 1)";
            $bindings[] = $estab;
        }

        $page    = max(1, (int)(\request()->get('page') ?? 1));
        $perPage = 20;
        $offset  = ($page - 1) * $perPage;

        $total = $this->scalar("SELECT COUNT(*) FROM profissionais pr $where", $bindings);

        $profissionais = $this->query(
            "SELECT pr.*,
                    GROUP_CONCAT(DISTINCT esp.nome) as especialidade,
                    GROUP_CONCAT(DISTINCT pest.estabelecimento_id) as estab_ids,
                    GROUP_CONCAT(DISTINCT estabs.nome) as estabelecimento
             FROM profissionais pr
             LEFT JOIN profissional_especialidades pe ON pe.profissional_id = pr.id
             LEFT JOIN especialidades esp ON esp.id = pe.especialidade_id
             LEFT JOIN profissional_estabelecimentos pest ON pest.profissional_id = pr.id AND pest.ativo = 1
             LEFT JOIN estabelecimentos estabs ON estabs.id = pest.estabelecimento_id
             $where
             GROUP BY pr.id
             ORDER BY pr.nome ASC LIMIT $perPage OFFSET $offset",
            $bindings
        );

        $totalPages = max(1, (int)ceil($total / $perPage));

        $especialidades   = $this->query("SELECT * FROM especialidades ORDER BY nome ASC");
        $estabelecimentos = $this->query("SELECT id, nome FROM estabelecimentos ORDER BY nome ASC");
        $especialidadesLista = $especialidades;

        // Para cada profissional, carregar IDs de especialidades e estabelecimentos das pivots
        $profEspIds   = [];
        $profEstabIds = [];
        if (!empty($profissionais)) {
            $ids = implode(',', array_map(fn($p) => (int)$p->id, $profissionais));
            foreach ($this->query("SELECT profissional_id, especialidade_id FROM profissional_especialidades WHERE profissional_id IN ($ids)") as $row) {
                $profEspIds[(int)$row->profissional_id][] = (int)$row->especialidade_id;
            }
            foreach ($this->query("SELECT profissional_id, estabelecimento_id FROM profissional_estabelecimentos WHERE profissional_id IN ($ids) AND ativo = 1") as $row) {
                $profEstabIds[(int)$row->profissional_id][] = (int)$row->estabelecimento_id;
            }
        }

        $sessionRole = $_SESSION['user_role'] ?? null;

        \response()->render('components.profissionais', compact(
            'profissionais', 'especialidades', 'especialidadesLista', 'estabelecimentos',
            'especialidade', 'estab', 'page', 'totalPages', 'total',
            'profEspIds', 'profEstabIds', 'sessionRole'
        ));
    }

    // ── Leitos ─────────────────────────────────────────────────────────────────

    public function leitos()
    {
        $sessionRole = $_SESSION['user_role'] ?? null;
        $leitosTotal    = $this->scalar('SELECT COALESCE(SUM(total),0) FROM leitos');
        $leitosOcupados = $this->scalar('SELECT COALESCE(SUM(ocupados),0) FROM leitos');
        $leitosDisp     = $leitosTotal - $leitosOcupados;
        $taxaOcupacao   = $leitosTotal > 0 ? round($leitosOcupados / $leitosTotal * 100, 1) : 0;

        $leitos = $this->query(
            "SELECT l.*, e.nome as estabelecimento
             FROM leitos l LEFT JOIN estabelecimentos e ON e.id = l.estabelecimento_id
             ORDER BY e.nome ASC"
        );

        $estabelecimentos = $this->query("SELECT id, nome FROM estabelecimentos ORDER BY nome ASC");

        \response()->render('components.leitos', compact(
            'leitosTotal', 'leitosOcupados', 'leitosDisp', 'taxaOcupacao', 'leitos', 'estabelecimentos', 'sessionRole'
        ));
    }

    // ── Doenças Notificáveis ───────────────────────────────────────────────────

    public function doencas()
    {
        $sessionRole = $_SESSION['user_role'] ?? null;
        $totalAtivos = $this->scalar('SELECT COALESCE(SUM(casos_ativos),0) FROM doencas');
        $totalNotif  = $this->scalar('SELECT COALESCE(SUM(notificacoes),0) FROM doencas');
        $altaRisco   = $this->scalar("SELECT COUNT(*) FROM doencas WHERE risco = 'Alto'");

        $doencas = $this->query("SELECT * FROM doencas ORDER BY casos_ativos DESC");

        \response()->render('components.doencas', compact('doencas', 'totalAtivos', 'totalNotif', 'altaRisco', 'sessionRole'));
    }

    // ── Mapa de Focos ──────────────────────────────────────────────────────────

    public function focos()
    {
        $sessionRole = $_SESSION['user_role'] ?? null;
        $tipo = \request()->get('tipo') ?? 'Todos';

        $where    = $tipo !== 'Todos' ? "WHERE tipo = ?" : "WHERE 1=1";
        $bindings = $tipo !== 'Todos' ? [$tipo] : [];

        $focos     = $this->query("SELECT * FROM focos $where ORDER BY data DESC", $bindings);
        $focosJson = json_encode($focos);

        $contagem    = $this->query("SELECT tipo, COUNT(*) as total FROM focos WHERE status = 'Ativo' GROUP BY tipo");
        $doencasLista = $this->query("SELECT id, nome FROM doencas ORDER BY nome ASC");

        \response()->render('components.focos', compact('focos', 'focosJson', 'contagem', 'tipo', 'doencasLista', 'sessionRole'));
    }

    // ── Especialidades ─────────────────────────────────────────────────────────

    public function especialidades()
    {
        $busca = \request()->get('busca') ?? '';

        $where    = $busca ? "WHERE esp.nome LIKE ?" : "WHERE 1=1";
        $bindings = $busca ? ["%$busca%"] : [];

        // Especialidades da tabela gerenciável
        $especialidades = $this->query(
            "SELECT esp.*,
                    COUNT(DISTINCT ee.estabelecimento_id) as total_estabelecimentos,
                    COUNT(DISTINCT pr.id) as total_profissionais
             FROM especialidades esp
             LEFT JOIN estabelecimento_especialidades ee ON ee.especialidade_id = esp.id
             LEFT JOIN profissionais pr ON pr.especialidade = esp.nome AND pr.ativo = 1
             $where
             GROUP BY esp.id
             ORDER BY esp.nome ASC",
            $bindings
        );

        // Por especialidade: quais estabelecimentos a oferecem + contagem de médicos
        $detalhes = $this->query(
            "SELECT esp.nome as especialidade, e.id as estabelecimento_id, e.nome as estabelecimento,
                    e.horario_funcionamento, e.bairro, e.telefone,
                    COUNT(pr.id) as profissionais
             FROM especialidades esp
             JOIN estabelecimento_especialidades ee ON ee.especialidade_id = esp.id
             JOIN estabelecimentos e ON e.id = ee.estabelecimento_id
             LEFT JOIN profissional_estabelecimentos pest ON pest.estabelecimento_id = e.id AND pest.ativo = 1
             LEFT JOIN profissional_especialidades pe2 ON pe2.profissional_id = pest.profissional_id
             LEFT JOIN especialidades esp2 ON esp2.id = pe2.especialidade_id AND esp2.nome = esp.nome
             LEFT JOIN profissionais pr ON pr.id = pest.profissional_id AND pr.ativo = 1 AND esp2.id IS NOT NULL
             $where
             GROUP BY esp.nome, ee.estabelecimento_id
             ORDER BY esp.nome ASC, e.nome ASC",
            $bindings
        );

        \response()->render('components.especialidades', compact('especialidades', 'detalhes', 'busca'));
    }

    public function storeEspecialidade()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $nome = trim($_POST['nome'] ?? '');
        if ($nome) {
            $this->mutate("INSERT OR IGNORE INTO especialidades (nome) VALUES (?)", [$nome]);
        }
        $this->redirectBack('/especialidades', 'Especialidade criada com sucesso.');
    }

    public function updateEspecialidade($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $nome = trim($_POST['nome'] ?? '');
        if ($nome) {
            // Atualiza o nome na tabela de especialidades e nos profissionais (em cascata)
            $old = $this->query("SELECT nome FROM especialidades WHERE id = ? LIMIT 1", [$id]);
            $oldNome = $old[0]->nome ?? null;
            $this->mutate("UPDATE especialidades SET nome = ? WHERE id = ?", [$nome, $id]);
            if ($oldNome && $oldNome !== $nome) {
                $this->mutate("UPDATE profissionais SET especialidade = ? WHERE especialidade = ?", [$nome, $oldNome]);
                $this->mutate("UPDATE consultas SET especialidade = ? WHERE especialidade = ?", [$nome, $oldNome]);
            }
        }
        $this->redirectBack('/especialidades', 'Especialidade atualizada.');
    }

    public function deleteEspecialidade($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM estabelecimento_especialidades WHERE especialidade_id = ?", [$id]);
        $this->mutate("DELETE FROM especialidades WHERE id = ?", [$id]);
        $this->redirectBack('/especialidades', 'Especialidade removida.');
    }

    // ── Detalhe de Estabelecimento ─────────────────────────────────────────────

    public function showEstablishment($id)
    {
        $estabelecimento = $this->query("SELECT * FROM estabelecimentos WHERE id = ? LIMIT 1", [$id]);
        $estabelecimento = $estabelecimento[0] ?? null;

        if (!$estabelecimento) {
            \redirect('/establishments');
            return;
        }

        $profissionais = $this->query(
            "SELECT pr.nome, pr.especialidade, pr.cbo, pr.ativo
             FROM profissionais pr
             JOIN profissional_estabelecimentos pest ON pest.profissional_id = pr.id AND pest.ativo = 1
             WHERE pest.estabelecimento_id = ?
             ORDER BY pr.especialidade ASC, pr.nome ASC",
            [$id]
        );

        $equipamentos = $this->query(
            "SELECT nome, tipo, quantidade, em_uso, sus FROM equipamentos WHERE estabelecimento_id = ? ORDER BY tipo ASC, nome ASC",
            [$id]
        );

        $leitos = $this->query(
            "SELECT tipo, total, ocupados, sus FROM leitos WHERE estabelecimento_id = ? ORDER BY tipo ASC",
            [$id]
        );

        // Especialidades únicas oferecidas via pivot
        $especialidades = $this->query(
            "SELECT DISTINCT esp.nome as especialidade
             FROM especialidades esp
             JOIN profissional_especialidades pe ON pe.especialidade_id = esp.id
             JOIN profissional_estabelecimentos pest ON pest.profissional_id = pe.profissional_id AND pest.ativo = 1
             JOIN profissionais pr ON pr.id = pe.profissional_id AND pr.ativo = 1
             WHERE pest.estabelecimento_id = ?
             ORDER BY esp.nome ASC",
            [$id]
        );

        \response()->render('components.establishment-show', compact(
            'estabelecimento', 'profissionais', 'equipamentos', 'leitos', 'especialidades'
        ));
    }

    // ── Perfil ─────────────────────────────────────────────────────────────────

    public function perfil()
    {
        $userId = ($_SESSION['user_id'] ?? null);
        $user   = $this->query("SELECT id, name, email, role FROM users WHERE id = ? LIMIT 1", [$userId]);
        $user   = $user[0] ?? null;

        // Verificar se já solicitou exclusão
        $exclusaoSolicitada = null;
        try {
            $row = Capsule::selectOne(
                "SELECT exclusao_solicitada_at FROM users WHERE id = ? LIMIT 1", [$userId]
            );
            $exclusaoSolicitada = $row->exclusao_solicitada_at ?? null;
        } catch (\Exception $e) {}

        \response()->render('components.perfil', compact('user', 'exclusaoSolicitada'));
    }

    public function updateSenha()
    {
        $this->validateCsrf();
        $userId  = ($_SESSION['user_id'] ?? null);
        $atual   = $_POST['senha_atual']        ?? '';
        $nova    = $_POST['senha_nova']          ?? '';
        $confirm = $_POST['senha_confirmacao']   ?? '';

        if (!$atual || !$nova || !$confirm) {
            $this->redirectBack('/perfil', 'Preencha todos os campos de senha.', false);
            return;
        }
        if (strlen($nova) < 8) {
            $this->redirectBack('/perfil', 'A nova senha deve ter pelo menos 8 caracteres.', false);
            return;
        }
        if ($nova !== $confirm) {
            $this->redirectBack('/perfil', 'A nova senha e a confirmação não conferem.', false);
            return;
        }

        $user = Capsule::selectOne("SELECT password FROM users WHERE id = ? LIMIT 1", [$userId]);
        if (!$user || !password_verify($atual, $user->password)) {
            $this->redirectBack('/perfil', 'Senha atual incorreta.', false);
            return;
        }

        Capsule::statement(
            "UPDATE users SET password = ? WHERE id = ?",
            [password_hash($nova, PASSWORD_DEFAULT), $userId]
        );

        $this->audit('ALTERACAO_SENHA', 'users', (int)$userId);
        $this->redirectBack('/perfil', 'Senha alterada com sucesso.');
    }

    public function solicitarExclusao()
    {
        $this->validateCsrf();
        $userId = ($_SESSION['user_id'] ?? null);
        if (!$userId) { \redirect('/auth/login'); return; }

        // Garantir coluna
        try { Capsule::statement("ALTER TABLE users ADD COLUMN exclusao_solicitada_at TEXT"); } catch (\Exception $e) {}
        try { Capsule::statement("ALTER TABLE users ADD COLUMN exclusao_motivo TEXT"); } catch (\Exception $e) {}

        Capsule::statement(
            "UPDATE users SET exclusao_solicitada_at = datetime('now'), exclusao_motivo = ? WHERE id = ?",
            [\request()->get('motivo') ?? null, $userId]
        );

        $this->audit('SOLICITACAO_EXCLUSAO', 'users', $userId);
        $this->redirectBack('/perfil', 'Sua solicitação foi registrada. O gestor será notificado.');
    }

    public function anonimizarUsuario($id)
    {
        $this->requireGestor();
        $this->validateCsrf();

        $user = Capsule::selectOne("SELECT id, paciente_id FROM users WHERE id = ? LIMIT 1", [(int)$id]);
        if (!$user) {
            $this->redirectBack('/usuarios', 'Usuário não encontrado.', false);
            return;
        }

        // ID opaco para evitar correlação por sequência
        $anonId = 'ANON_' . bin2hex(random_bytes(8));

        // Anonimizar dados pessoais do user
        Capsule::statement(
            "UPDATE users SET name = ?, email = ?,
             cpf = NULL, crm = NULL, exclusao_solicitada_at = NULL, exclusao_motivo = NULL WHERE id = ?",
            [$anonId, $anonId . '@removido.local', $user->id]
        );

        if ($user->paciente_id) {
            $pacienteId = (int)$user->paciente_id;

            // Anonimizar dados do paciente
            Capsule::statement(
                "UPDATE pacientes SET nome = ?, cpf = NULL, cartao_sus = NULL,
                 rg = NULL, orgao_expedidor = NULL, data_nascimento = NULL,
                 telefone = NULL, logradouro = NULL, numero = NULL, complemento = NULL,
                 cep = NULL, nome_emergencia = NULL, telefone_emergencia = NULL
                 WHERE id = ?",
                [$anonId, $pacienteId]
            );

            // Apagar dados clínicos das consultas
            Capsule::statement(
                "UPDATE consultas SET sintomas = NULL, resultado = NULL WHERE paciente_id = ?",
                [$pacienteId]
            );

            // Apagar evoluções clínicas
            Capsule::statement(
                "DELETE FROM evolucoes_clinicas WHERE paciente_id = ?",
                [$pacienteId]
            );

            // Apagar registros clínicos (alergias, medicamentos, observações)
            Capsule::statement(
                "DELETE FROM registros_clinicos WHERE paciente_id = ?",
                [$pacienteId]
            );

            // Apagar arquivos físicos de documentos e registros
            $docs = Capsule::select("SELECT id, caminho FROM documentos WHERE paciente_id = ?", [$pacienteId]);
            foreach ($docs as $doc) {
                if ($doc->caminho && file_exists($doc->caminho)) {
                    @unlink($doc->caminho);
                }
            }
            Capsule::statement("DELETE FROM documentos WHERE paciente_id = ?", [$pacienteId]);
        }

        $this->audit('ANONIMIZACAO', 'users', (int)$id, 'Dados anonimizados conforme Art. 18 LGPD. ID opaco: ' . $anonId);
        $this->redirectBack('/usuarios', 'Dados do usuário anonimizados com sucesso (LGPD Art. 18).');
    }

    // ── Detalhe de Paciente ────────────────────────────────────────────────────

    public function showPaciente($id)
    {
        $role = ($_SESSION['user_role'] ?? null);

        // Paciente só vê o próprio prontuário
        if ($role === 'paciente' && (int)($_SESSION['paciente_id'] ?? 0) !== (int)$id) {
            \redirect('/perfil');
            return;
        }

        // Médico só acessa se tiver ao menos uma consulta vinculada a ele com este paciente
        if ($role === 'medico') {
            $profId = ($_SESSION['profissional_id'] ?? null);
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [$id, $profId]
            );
            if (!$relacao) {
                \redirect('/consultas');
                return;
            }
        }

        // Qualquer outro perfil sem permissão
        if (!in_array($role, ['gestor', 'medico', 'paciente'])) {
            \redirect('/');
            return;
        }

        $this->ensurePacienteIdentidadeCols();
        $this->ensureConsultaCols();

        $paciente = $this->query("SELECT * FROM pacientes WHERE id = ? LIMIT 1", [$id]);
        $paciente = $paciente[0] ?? null;
        if (!$paciente) { \redirect('/pacientes'); return; }

        $this->audit('ACESSO_PRONTUARIO', 'pacientes', (int)$id);

        $consultas = $this->query(
            "SELECT c.*, pr.nome as profissional, e.nome as unidade
             FROM consultas c
             LEFT JOIN profissionais pr ON pr.id = c.profissional_id
             LEFT JOIN estabelecimentos e ON e.id = c.estabelecimento_id
             WHERE c.paciente_id = ? ORDER BY c.data DESC LIMIT 30",
            [$id]
        );

        $documentos = $this->query(
            "SELECT d.*, pr.nome as profissional, e.nome as unidade
             FROM documentos d
             LEFT JOIN profissionais pr ON pr.id = d.profissional_id
             LEFT JOIN estabelecimentos e ON e.id = d.estabelecimento_id
             WHERE d.paciente_id = ? ORDER BY d.data_upload DESC",
            [$id]
        );

        // Documento de identidade mais recente
        $docIdentidade = null;
        foreach ($documentos as $d) {
            if ($d->tipo === 'Identidade') { $docIdentidade = $d; break; }
        }

        $profissionaisLista    = $this->query("SELECT id, nome, especialidade FROM profissionais WHERE ativo = 1 ORDER BY nome ASC");
        $estabelecimentosLista = $this->query("SELECT id, nome FROM estabelecimentos ORDER BY nome ASC");

        // Histórico de auditoria do prontuário (ações sobre este paciente e suas consultas)
        $historico = [];
        try {
            // Eventos diretos sobre o paciente
            $logsP = $this->query(
                "SELECT al.acao, al.detalhes, al.created_at, al.ip,
                        u.name as responsavel, u.role as responsavel_role
                 FROM audit_logs al
                 LEFT JOIN users u ON u.id = al.user_id
                 WHERE al.tabela = 'pacientes' AND al.registro_id = ?
                 ORDER BY al.created_at DESC LIMIT 50",
                [$id]
            );
            // Eventos sobre documentos deste paciente
            $docIds = array_map(fn($d) => (int)$d->id, $documentos);
            $logsD  = [];
            if (!empty($docIds)) {
                $placeholders = implode(',', array_fill(0, count($docIds), '?'));
                $logsD = $this->query(
                    "SELECT al.acao, al.detalhes, al.created_at, al.ip,
                            u.name as responsavel, u.role as responsavel_role
                     FROM audit_logs al
                     LEFT JOIN users u ON u.id = al.user_id
                     WHERE al.tabela = 'documentos' AND al.registro_id IN ($placeholders)
                     ORDER BY al.created_at DESC LIMIT 20",
                    $docIds
                );
            }
            // Eventos sobre consultas deste paciente
            $consultaIds = array_map(fn($c) => (int)$c->id, $consultas);
            $logsC = [];
            if (!empty($consultaIds)) {
                $placeholders = implode(',', array_fill(0, count($consultaIds), '?'));
                $logsC = $this->query(
                    "SELECT al.acao, al.detalhes, al.created_at, al.ip,
                            u.name as responsavel, u.role as responsavel_role
                     FROM audit_logs al
                     LEFT JOIN users u ON u.id = al.user_id
                     WHERE al.tabela = 'consultas' AND al.registro_id IN ($placeholders)
                     ORDER BY al.created_at DESC LIMIT 30",
                    $consultaIds
                );
            }
            // Mesclar e ordenar por data decrescente
            $historico = array_merge($logsP, $logsD, $logsC);
            usort($historico, fn($a, $b) => strcmp($b->created_at, $a->created_at));
            $historico = array_slice($historico, 0, 60);
        } catch (\Exception $e) {}

        // ── Evoluções Clínicas ────────────────────────────────────────────────
        $profId = (int)($_SESSION['profissional_id'] ?? 0);
        $podeEvolucao = ($role === 'medico') && (bool)$this->scalar(
            "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
            [$id, $profId]
        );

        // Roots (evoluções originais, nunca editadas ou base de edições)
        $evoRoots = $this->query(
            "SELECT ec.*, u.name as criado_por_nome, pr.nome as profissional_nome, pr.especialidade as profissional_esp
             FROM evolucoes_clinicas ec
             LEFT JOIN users u ON u.id = ec.created_by
             LEFT JOIN profissionais pr ON pr.id = ec.profissional_id
             WHERE ec.paciente_id = ? AND ec.editado_de IS NULL
             ORDER BY ec.created_at DESC",
            [$id]
        );

        // Versões (edições de evoluções existentes)
        $evoVersoes = $this->query(
            "SELECT ec.*, u.name as criado_por_nome, pr.nome as profissional_nome, pr.especialidade as profissional_esp
             FROM evolucoes_clinicas ec
             LEFT JOIN users u ON u.id = ec.created_by
             LEFT JOIN profissionais pr ON pr.id = ec.profissional_id
             WHERE ec.paciente_id = ? AND ec.editado_de IS NOT NULL
             ORDER BY ec.created_at DESC",
            [$id]
        );

        $versoesByRoot = [];
        foreach ($evoVersoes as $v) {
            $versoesByRoot[(int)$v->editado_de][] = $v;
        }

        $evolucoes = [];
        foreach ($evoRoots as $root) {
            $versoes = $versoesByRoot[(int)$root->id] ?? [];
            $evolucoes[] = [
                'current'     => !empty($versoes) ? $versoes[0] : $root,
                'root'        => $root,
                'versoes'     => $versoes,
                'has_history' => !empty($versoes),
            ];
        }

        $especialidadesEvo = $this->query("SELECT id, nome FROM especialidades WHERE nome != 'teste' ORDER BY nome");

        // ── Registros Clínicos (alergias, medicamentos, observações) ─────────
        $this->ensureRegistrosClinicos();
        $registrosClinicos = $this->query(
            "SELECT rc.*, pr.nome as prof_nome, pr.especialidade as prof_esp
             FROM registros_clinicos rc
             LEFT JOIN profissionais pr ON pr.id = rc.profissional_id
             WHERE rc.paciente_id = ? ORDER BY rc.tipo ASC, rc.created_at ASC",
            [$id]
        );
        $alergias    = array_values(array_filter($registrosClinicos, fn($r) => $r->tipo === 'alergia'));
        $medicamentos = array_values(array_filter($registrosClinicos, fn($r) => $r->tipo === 'medicamento'));
        $observacoes = array_values(array_filter($registrosClinicos, fn($r) => $r->tipo === 'observacao'));

        // Pode editar registros clínicos: gestor ou médico com relação clínica
        $podeClinicos = $role === 'gestor' || ($role === 'medico' && $podeEvolucao);

        \response()->render('components.paciente-show', compact(
            'paciente', 'consultas', 'documentos', 'docIdentidade',
            'profissionaisLista', 'estabelecimentosLista', 'historico',
            'evolucoes', 'podeEvolucao', 'especialidadesEvo',
            'alergias', 'medicamentos', 'observacoes', 'podeClinicos'
        ));
    }

    private function ensureRegistrosClinicos(): void
    {
        try {
            Capsule::statement("CREATE TABLE IF NOT EXISTS registros_clinicos (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                paciente_id INTEGER NOT NULL,
                tipo TEXT NOT NULL,
                descricao TEXT NOT NULL,
                profissional_id INTEGER,
                created_at TEXT DEFAULT (datetime('now'))
            )");
        } catch (\Exception $e) {}
    }

    public function storeRegistroClinco($pacienteId)
    {
        $this->validateCsrf();
        $role   = ($_SESSION['user_role'] ?? null);
        $profId = ($_SESSION['profissional_id'] ?? null);
        $pacienteId = (int)$pacienteId;

        if ($role === 'paciente') { \redirect('/'); return; }

        $tipo    = $_POST['tipo'] ?? '';
        $descricao = trim($_POST['descricao'] ?? '');
        if (!in_array($tipo, ['alergia','medicamento','observacao']) || $descricao === '') {
            $this->redirectBack('/pacientes/' . $pacienteId, 'Dados inválidos.');
            return;
        }

        $this->mutate(
            "INSERT INTO registros_clinicos (paciente_id, tipo, descricao, profissional_id, created_at)
             VALUES (?, ?, ?, ?, datetime('now'))",
            [$pacienteId, $tipo, $descricao, $profId ?: null]
        );
        $newId = (int)(Capsule::selectOne("SELECT last_insert_rowid() as id")->id ?? 0);
        $this->audit('REGISTRO_CLINICO_CRIADO', 'registros_clinicos', $newId);
        $this->redirectBack('/pacientes/' . $pacienteId, ucfirst($tipo) . ' adicionada com sucesso.');
    }

    public function updateRegistroClinco($rcId)
    {
        $this->validateCsrf();
        $role   = ($_SESSION['user_role'] ?? null);
        $rcId   = (int)$rcId;

        if ($role === 'paciente') { \redirect('/'); return; }

        $rc = Capsule::selectOne("SELECT * FROM registros_clinicos WHERE id = ? LIMIT 1", [$rcId]);
        if (!$rc) { \redirect('/pacientes'); return; }

        $descricao = trim($_POST['descricao'] ?? '');
        if ($descricao === '') {
            $this->redirectBack('/pacientes/' . $rc->paciente_id, 'Descrição não pode ser vazia.');
            return;
        }

        $this->mutate(
            "UPDATE registros_clinicos SET descricao = ? WHERE id = ?",
            [$descricao, $rcId]
        );
        $this->audit('REGISTRO_CLINICO_EDITADO', 'registros_clinicos', $rcId);
        $this->redirectBack('/pacientes/' . $rc->paciente_id, 'Registro atualizado.');
    }

    public function deleteRegistroClinco($rcId)
    {
        $this->validateCsrf();
        $role = ($_SESSION['user_role'] ?? null);
        $rcId = (int)$rcId;

        if ($role === 'paciente') { \redirect('/'); return; }

        $rc = Capsule::selectOne("SELECT * FROM registros_clinicos WHERE id = ? LIMIT 1", [$rcId]);
        if (!$rc) { \redirect('/pacientes'); return; }

        $this->mutate("DELETE FROM registros_clinicos WHERE id = ?", [$rcId]);
        $this->audit('REGISTRO_CLINICO_REMOVIDO', 'registros_clinicos', $rcId);
        $this->redirectBack('/pacientes/' . $rc->paciente_id, 'Registro removido.');
    }

    // ── Detalhe de Profissional ────────────────────────────────────────────────

    public function showProfissional($id)
    {
        $profissional = $this->query(
            "SELECT pr.*,
                    GROUP_CONCAT(DISTINCT esp.nome) as especialidades_lista,
                    GROUP_CONCAT(DISTINCT estabs.nome) as estabelecimentos_lista
             FROM profissionais pr
             LEFT JOIN profissional_especialidades pe ON pe.profissional_id = pr.id
             LEFT JOIN especialidades esp ON esp.id = pe.especialidade_id
             LEFT JOIN profissional_estabelecimentos pest ON pest.profissional_id = pr.id AND pest.ativo = 1
             LEFT JOIN estabelecimentos estabs ON estabs.id = pest.estabelecimento_id
             WHERE pr.id = ?
             GROUP BY pr.id
             LIMIT 1",
            [$id]
        );
        $profissional = $profissional[0] ?? null;
        if (!$profissional) { \redirect('/profissionais'); return; }

        // Pacientes atendidos (últimas consultas)
        $pacientesAtendidos = $this->query(
            "SELECT DISTINCT p.id, p.nome, p.data_nascimento, p.sexo, MAX(c.data) as ultima_consulta,
                    COUNT(*) as total_consultas
             FROM consultas c
             LEFT JOIN pacientes p ON p.id = c.paciente_id
             WHERE c.profissional_id = ?
             GROUP BY p.id ORDER BY ultima_consulta DESC LIMIT 20",
            [$id]
        );

        // Agenda futura
        $agenda = $this->query(
            "SELECT c.*, p.nome as paciente
             FROM consultas c
             LEFT JOIN pacientes p ON p.id = c.paciente_id
             WHERE c.profissional_id = ? AND c.data >= datetime('now')
             ORDER BY c.data ASC LIMIT 10",
            [$id]
        );

        \response()->render('components.profissional-show', compact(
            'profissional', 'pacientesAtendidos', 'agenda'
        ));
    }

    // ── Agendar Consulta (Paciente) ────────────────────────────────────────────

    public function agendarConsultaForm()
    {
        $pacienteId = ($_SESSION['paciente_id'] ?? null);

        // Buscar bairro/CEP do paciente logado para sugerir unidade próxima
        $paciente = null;
        if ($pacienteId) {
            $rows = $this->query("SELECT * FROM pacientes WHERE id = ? LIMIT 1", [$pacienteId]);
            $paciente = $rows[0] ?? null;
        }

        // Especialidades disponíveis (apenas as que têm profissional ativo)
        $especialidades = $this->query("SELECT DISTINCT especialidade FROM profissionais WHERE ativo = 1 ORDER BY especialidade ASC");

        // Para cada estabelecimento, quais especialidades ele oferece
        $estabEspRows = $this->query(
            "SELECT e.id, e.nome, e.bairro, e.horario_funcionamento,
                    GROUP_CONCAT(DISTINCT pr.especialidade) as especialidades,
                    CASE WHEN UPPER(e.bairro) = UPPER(?) THEN 0 ELSE 1 END as distancia_ordem
             FROM estabelecimentos e
             LEFT JOIN profissional_estabelecimentos pest2 ON pest2.estabelecimento_id = e.id AND pest2.ativo = 1
             LEFT JOIN profissionais pr ON pr.id = pest2.profissional_id AND pr.ativo = 1
             GROUP BY e.id
             ORDER BY distancia_ordem ASC, e.nome ASC",
            [$paciente->bairro ?? '']
        );

        $estabelecimentos = $estabEspRows;

        // Mapa JSON: especialidade → array de estabelecimento_ids que a oferecem
        $espEstabMap = [];
        foreach ($estabEspRows as $row) {
            foreach (explode(',', $row->especialidades ?? '') as $esp) {
                $esp = trim($esp);
                if ($esp) $espEstabMap[$esp][] = (string)$row->id;
            }
        }
        $espEstabMapJson = json_encode($espEstabMap);

        $pacientesLista = $this->query("SELECT id, nome FROM pacientes ORDER BY nome ASC");

        \response()->render('components.consultas-agendar', compact(
            'paciente', 'estabelecimentos', 'especialidades', 'espEstabMapJson', 'pacientesLista'
        ));
    }

    public function agendarConsulta()
    {
        $this->validateCsrf();
        $role       = ($_SESSION['user_role'] ?? null);
        $pacienteId = ($role === 'paciente') ? ($_SESSION['paciente_id'] ?? null) : ($_POST['paciente_id'] ?? null);

        // Sintomas selecionados como texto concatenado
        $sintomas = !empty($_POST['sintomas']) ? implode(', ', (array)$_POST['sintomas']) : null;

        // Data preferencial (sem horário — médico confirma o horário)
        $dataPref = ($_POST['data'] ?? date('Y-m-d')) . ' 00:00:00';

        $this->mutate(
            "INSERT INTO consultas (paciente_id, profissional_id, estabelecimento_id, data, especialidade, status, sintomas) VALUES (?, NULL, ?, ?, ?, 'Solicitado', ?)",
            [$pacienteId, $_POST['estabelecimento_id'] ?? null,
             $dataPref, $_POST['especialidade'] ?? '', $sintomas]
        );

        $redirect = ($role === 'paciente') ? '/perfil' : '/consultas';
        $this->redirectBack($redirect, 'Solicitação de consulta enviada com sucesso.');
    }

    // ── Upload de Documento ────────────────────────────────────────────────────

    public function storeDocumento()
    {
        $this->validateCsrf();
        $role = ($_SESSION['user_role'] ?? null);

        // paciente_id: da sessão se paciente, caso contrário do POST (gestor/médico)
        $pacienteId = ($role === 'paciente')
            ? (int)($_SESSION['paciente_id'] ?? 0)
            : (int)($_POST['paciente_id'] ?? 0);
        if (!$pacienteId) {
            $this->redirectBack('/', 'Paciente inválido.', false);
            return;
        }

        // profissional_id sempre definido pelo servidor — nunca aceitar do POST
        $profId = ($role === 'medico') ? (int)($_SESSION['profissional_id'] ?? 0) ?: null : null;

        $destDir = 'storage/documentos/';
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);

        $caminho = null;
        $nomeOriginal = null;
        if (!empty($_FILES['arquivo']['name'])) {
            $nomeOriginal = basename($_FILES['arquivo']['name']);
            $ext          = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
            $allowed      = ['pdf', 'jpg', 'jpeg', 'png'];
            if (in_array($ext, $allowed)) {
                $destName = uniqid('doc_') . '.' . $ext;
                $caminho  = $destDir . $destName;
                move_uploaded_file($_FILES['arquivo']['tmp_name'], $caminho);
            }
        }

        $this->mutate(
            "INSERT INTO documentos (paciente_id, profissional_id, estabelecimento_id, tipo, descricao, nome_original, caminho, data_upload)
             VALUES (?, ?, ?, ?, ?, ?, ?, datetime('now'))",
            [$pacienteId, $profId,
             $_POST['estabelecimento_id'] ?? null,
             $_POST['tipo'] ?? 'Exame', $_POST['descricao'] ?? null,
             $nomeOriginal, $caminho]
        );

        $redirect = ($role === 'paciente') ? '/perfil' : '/pacientes/' . $pacienteId;
        $this->redirectBack($redirect, 'Documento enviado com sucesso.');
    }

    // ── Servir Documento Clínico (rota autenticada) ────────────────────────────

    public function serveDocumento($id)
    {
        $role       = ($_SESSION['user_role'] ?? null);
        $userId     = ($_SESSION['user_id'] ?? null);
        $pacienteId = ($_SESSION['paciente_id'] ?? null);
        $profId     = ($_SESSION['profissional_id'] ?? null);

        $doc = Capsule::selectOne("SELECT * FROM documentos WHERE id = ? LIMIT 1", [$id]);
        if (!$doc) { \response()->json(['error' => 'Não encontrado'], 404); return; }

        // Controle de acesso: gestor vê tudo; paciente vê só os seus; médico vê dos seus pacientes
        $autorizado = false;
        if ($role === 'gestor') {
            $autorizado = true;
        } elseif ($role === 'paciente' && (int)$doc->paciente_id === (int)$pacienteId) {
            $autorizado = true;
        } elseif ($role === 'medico') {
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [$doc->paciente_id, $profId]
            );
            $autorizado = (bool)$relacao;
        }

        if (!$autorizado) { \redirect('/'); return; }

        $caminho = $doc->caminho;
        if (!$caminho || !file_exists($caminho)) {
            \response()->json(['error' => 'Arquivo não encontrado'], 404);
            return;
        }

        $this->audit('DOWNLOAD_DOCUMENTO', 'documentos', $id);

        $mime = mime_content_type($caminho) ?: 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . basename($caminho) . '"');
        header('Content-Length: ' . filesize($caminho));
        readfile($caminho);
        exit;
    }

    // ── Gerenciamento de Usuários ──────────────────────────────────────────────

    public function usuarios()
    {
        $this->requireGestor();

        $usuarios = $this->query(
            "SELECT u.*, pr.nome as profissional_nome, p.nome as paciente_nome
             FROM users u
             LEFT JOIN profissionais pr ON pr.id = u.profissional_id
             LEFT JOIN pacientes p ON p.id = u.paciente_id
             ORDER BY u.role ASC, u.name ASC"
        );

        $profissionaisLista = $this->query("SELECT id, nome, especialidade FROM profissionais WHERE ativo = 1 ORDER BY nome ASC");
        $pacientesLista     = $this->query("SELECT id, nome FROM pacientes ORDER BY nome ASC");

        \response()->render('components.usuarios', compact('usuarios', 'profissionaisLista', 'pacientesLista'));
    }

    public function updateUsuario($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $role   = $_POST['role'] ?? 'paciente';
        $profId = ($role === 'medico' && !empty($_POST['profissional_id'])) ? (int)$_POST['profissional_id'] : null;
        $pacId  = ($role === 'paciente' && !empty($_POST['paciente_id'])) ? (int)$_POST['paciente_id'] : null;

        $this->mutate(
            "UPDATE users SET role=?, profissional_id=?, paciente_id=? WHERE id=?",
            [$role, $profId, $pacId, $id]
        );
        $this->audit('ALTERACAO_ROLE', 'users', (int)$id, 'Role alterado para ' . $role);
        $this->redirectBack('/usuarios', 'Vínculos do usuário atualizados.');
    }

    public function deleteUsuario($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        if ($id == ($_SESSION['user_id'] ?? null)) {
            $this->redirectBack('/usuarios', 'Não é possível excluir o próprio usuário.', false);
            return;
        }
        $this->mutate("DELETE FROM users WHERE id = ?", [$id]);
        $this->redirectBack('/usuarios', 'Usuário removido.');
    }

    // ── Helpers CRUD ───────────────────────────────────────────────────────────

    private function ensurePacienteIdentidadeCols(): void
    {
        $cols = [
            'rg TEXT',
            'rg_orgao TEXT',
            'rg_uf TEXT',
            'identidade_verificada INTEGER DEFAULT 0',
            'identidade_verificada_por INTEGER',
            'identidade_verificada_em TEXT',
        ];
        foreach ($cols as $col) {
            try { Capsule::statement("ALTER TABLE pacientes ADD COLUMN $col"); } catch (\Exception $e) {}
        }
    }

    private function saveIdentidadeDoc(int $pacienteId, string $fileKey = 'doc_identidade'): void
    {
        if (empty($_FILES[$fileKey]['name'])) return;
        $destDir = 'storage/documentos/';
        if (!is_dir($destDir)) mkdir($destDir, 0755, true);
        $nomeOriginal = basename($_FILES[$fileKey]['name']);
        $ext = strtolower(pathinfo($nomeOriginal, PATHINFO_EXTENSION));
        if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png'])) return;
        $destName = uniqid('rg_') . '.' . $ext;
        $caminho  = $destDir . $destName;
        if (!move_uploaded_file($_FILES[$fileKey]['tmp_name'], $caminho)) return;
        $profId = ($_SESSION['profissional_id'] ?? null);
        $this->mutate(
            "INSERT INTO documentos (paciente_id, profissional_id, tipo, descricao, nome_original, caminho, data_upload)
             VALUES (?, ?, 'Identidade', 'Documento de Identidade (RG)', ?, ?, datetime('now'))",
            [$pacienteId, $profId, $nomeOriginal, $caminho]
        );
    }

    private function requireGestor(): void
    {
        if (($_SESSION['user_role'] ?? null) !== 'gestor') { \redirect('/'); exit; }
    }

    private function requireGestorOrMedico(): void
    {
        if (!in_array(($_SESSION['user_role'] ?? null), ['gestor', 'medico'])) { \redirect('/'); exit; }
    }

    /** Valida token CSRF; redireciona com erro se inválido */
    private function validateCsrf(): void
    {
        $token = $_POST['_csrf'] ?? '';
        if (!$token || !hash_equals($_SESSION['_csrf'] ?? '', $token)) {
            $this->redirectBack('/', 'Requisição inválida (token CSRF). Tente novamente.', false);
            exit;
        }
    }

    private function mutate(string $sql, array $bindings = []): bool
    {
        return Capsule::statement($sql, $bindings);
    }

    private function redirectBack(string $path, string $msg, bool $ok = true): void
    {
        $_SESSION['flash_msg']  = $msg;
        $_SESSION['flash_type'] = $ok ? 'success' : 'error';
        \redirect($path);
    }

    // ── CRUD Estabelecimentos ──────────────────────────────────────────────────

    public function storeEstablishment()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "INSERT INTO estabelecimentos (nome, cnes, cnpj, nome_empresarial, tipo_estabelecimento, gestao, logradouro, numero, bairro, cep, municipio, uf, telefone, horario_funcionamento, atualizado_em)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, datetime('now'))",
            [$_POST['nome'] ?? '', $_POST['cnes'] ?? '', $_POST['cnpj'] ?? null,
             $_POST['nome_empresarial'] ?? '', $_POST['tipo_estabelecimento'] ?? '',
             strtoupper($_POST['gestao'] ?? 'MUNICIPAL'), $_POST['logradouro'] ?? '',
             $_POST['numero'] ?? '', $_POST['bairro'] ?? '', $_POST['cep'] ?? '',
             $_POST['municipio'] ?? 'ITAPETININGA', $_POST['uf'] ?? 'SP',
             $_POST['telefone'] ?? null, $_POST['horario_funcionamento'] ?? null]
        );
        $newId = Capsule::getPdo()->lastInsertId();
        $this->syncEspecialidadesEstab($newId, $_POST['especialidades'] ?? []);
        $this->redirectBack('/establishments', 'Estabelecimento criado com sucesso.');
    }

    public function updateEstablishment($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "UPDATE estabelecimentos SET nome=?, cnes=?, cnpj=?, nome_empresarial=?, tipo_estabelecimento=?, gestao=?, logradouro=?, numero=?, bairro=?, cep=?, municipio=?, uf=?, telefone=?, horario_funcionamento=?, atualizado_em=datetime('now') WHERE id=?",
            [$_POST['nome'] ?? '', $_POST['cnes'] ?? '', $_POST['cnpj'] ?? null,
             $_POST['nome_empresarial'] ?? '', $_POST['tipo_estabelecimento'] ?? '',
             strtoupper($_POST['gestao'] ?? 'MUNICIPAL'), $_POST['logradouro'] ?? '',
             $_POST['numero'] ?? '', $_POST['bairro'] ?? '', $_POST['cep'] ?? '',
             $_POST['municipio'] ?? 'ITAPETININGA', $_POST['uf'] ?? 'SP',
             $_POST['telefone'] ?? null, $_POST['horario_funcionamento'] ?? null, $id]
        );
        $this->syncEspecialidadesEstab($id, $_POST['especialidades'] ?? []);
        $this->redirectBack('/establishments', 'Estabelecimento atualizado.');
    }

    private function syncEspecialidadesEstab($estabelecimentoId, array $especialidadeIds): void
    {
        $this->mutate("DELETE FROM estabelecimento_especialidades WHERE estabelecimento_id = ?", [$estabelecimentoId]);
        foreach ($especialidadeIds as $espId) {
            if ($espId) {
                $this->mutate(
                    "INSERT OR IGNORE INTO estabelecimento_especialidades (estabelecimento_id, especialidade_id) VALUES (?, ?)",
                    [$estabelecimentoId, (int)$espId]
                );
            }
        }
    }

    public function deleteEstablishment($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM estabelecimentos WHERE id = ?", [$id]);
        $this->redirectBack('/establishments', 'Estabelecimento removido.');
    }

    // ── CRUD Doenças ───────────────────────────────────────────────────────────

    public function storeDoenca()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "INSERT INTO doencas (nome, cid, casos_ativos, notificacoes, risco) VALUES (?, ?, ?, ?, ?)",
            [$_POST['nome'] ?? '', $_POST['cid'] ?? null,
             (int)($_POST['casos_ativos'] ?? 0), (int)($_POST['notificacoes'] ?? 0),
             $_POST['risco'] ?? 'Baixo']
        );
        $this->redirectBack('/doencas', 'Doença registrada com sucesso.');
    }

    public function updateDoenca($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "UPDATE doencas SET nome=?, cid=?, casos_ativos=?, notificacoes=?, risco=? WHERE id=?",
            [$_POST['nome'] ?? '', $_POST['cid'] ?? null,
             (int)($_POST['casos_ativos'] ?? 0), (int)($_POST['notificacoes'] ?? 0),
             $_POST['risco'] ?? 'Baixo', $id]
        );
        $this->redirectBack('/doencas', 'Doença atualizada.');
    }

    public function deleteDoenca($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM doencas WHERE id = ?", [$id]);
        $this->redirectBack('/doencas', 'Doença removida.');
    }

    // ── CRUD Focos ─────────────────────────────────────────────────────────────

    public function storeFoco()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "INSERT INTO focos (tipo, lat, lng, bairro, data, status) VALUES (?, ?, ?, ?, ?, ?)",
            [$_POST['tipo'] ?? '', (float)($_POST['lat'] ?? 0), (float)($_POST['lng'] ?? 0),
             $_POST['bairro'] ?? null, $_POST['data'] ?? date('Y-m-d'), $_POST['status'] ?? 'Ativo']
        );
        $this->redirectBack('/focos', 'Foco registrado com sucesso.');
    }

    public function updateFoco($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "UPDATE focos SET tipo=?, lat=?, lng=?, bairro=?, data=?, status=? WHERE id=?",
            [$_POST['tipo'] ?? '', (float)($_POST['lat'] ?? 0), (float)($_POST['lng'] ?? 0),
             $_POST['bairro'] ?? null, $_POST['data'] ?? date('Y-m-d'),
             $_POST['status'] ?? 'Ativo', $id]
        );
        $this->redirectBack('/focos', 'Foco atualizado.');
    }

    public function deleteFoco($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM focos WHERE id = ?", [$id]);
        $this->redirectBack('/focos', 'Foco removido.');
    }

    // ── CRUD Leitos ────────────────────────────────────────────────────────────

    public function storeLeito()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "INSERT INTO leitos (estabelecimento_id, tipo, total, ocupados, sus) VALUES (?, ?, ?, ?, ?)",
            [$_POST['estabelecimento_id'] ?? null, $_POST['tipo'] ?? '',
             (int)($_POST['total'] ?? 0), (int)($_POST['ocupados'] ?? 0),
             isset($_POST['sus']) ? 1 : 0]
        );
        $this->redirectBack('/leitos', 'Leito criado com sucesso.');
    }

    public function updateLeito($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "UPDATE leitos SET estabelecimento_id=?, tipo=?, total=?, ocupados=?, sus=? WHERE id=?",
            [$_POST['estabelecimento_id'] ?? null, $_POST['tipo'] ?? '',
             (int)($_POST['total'] ?? 0), (int)($_POST['ocupados'] ?? 0),
             isset($_POST['sus']) ? 1 : 0, $id]
        );
        $this->redirectBack('/leitos', 'Leito atualizado.');
    }

    public function deleteLeito($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM leitos WHERE id = ?", [$id]);
        $this->redirectBack('/leitos', 'Leito removido.');
    }

    // ── CRUD Equipamentos ──────────────────────────────────────────────────────

    public function storeEquipament()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "INSERT INTO equipamentos (estabelecimento_id, nome, tipo, quantidade, em_uso, sus) VALUES (?, ?, ?, ?, ?, ?)",
            [$_POST['estabelecimento_id'] ?? null, $_POST['nome'] ?? '',
             $_POST['tipo'] ?? '', (int)($_POST['quantidade'] ?? 0),
             (int)($_POST['em_uso'] ?? 0), isset($_POST['sus']) ? 1 : 0]
        );
        $this->redirectBack('/equipaments', 'Equipamento criado com sucesso.');
    }

    public function updateEquipament($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate(
            "UPDATE equipamentos SET estabelecimento_id=?, nome=?, tipo=?, quantidade=?, em_uso=?, sus=? WHERE id=?",
            [$_POST['estabelecimento_id'] ?? null, $_POST['nome'] ?? '',
             $_POST['tipo'] ?? '', (int)($_POST['quantidade'] ?? 0),
             (int)($_POST['em_uso'] ?? 0), isset($_POST['sus']) ? 1 : 0, $id]
        );
        $this->redirectBack('/equipaments', 'Equipamento atualizado.');
    }

    public function deleteEquipament($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM equipamentos WHERE id = ?", [$id]);
        $this->redirectBack('/equipaments', 'Equipamento removido.');
    }

    // ── CRUD Profissionais ─────────────────────────────────────────────────────

public function updateProfissional($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $id = (int)$id;

        // Gestor edita apenas: ativo, especialidades (pivot) e estabelecimentos (pivot)
        $this->mutate(
            "UPDATE profissionais SET ativo=? WHERE id=?",
            [isset($_POST['ativo']) ? 1 : 0, $id]
        );

        // Pivot especialidades — delete + reinsert
        $this->mutate("DELETE FROM profissional_especialidades WHERE profissional_id = ?", [$id]);
        $espIds = array_map('intval', array_filter($_POST['especialidades'] ?? [], 'is_numeric'));
        foreach ($espIds as $espId) {
            $this->mutate(
                "INSERT OR IGNORE INTO profissional_especialidades (profissional_id, especialidade_id) VALUES (?, ?)",
                [$id, $espId]
            );
        }

        // Pivot estabelecimentos — delete + reinsert
        $this->mutate("DELETE FROM profissional_estabelecimentos WHERE profissional_id = ?", [$id]);
        $estabIds = array_map('intval', array_filter($_POST['estabelecimentos'] ?? [], 'is_numeric'));
        foreach ($estabIds as $estabId) {
            $this->mutate(
                "INSERT OR IGNORE INTO profissional_estabelecimentos (profissional_id, estabelecimento_id, ativo) VALUES (?, ?, 1)",
                [$id, $estabId]
            );
        }

        // Sincroniza especialidade denormalizada (para compatibilidade com queries existentes)
        if (!empty($espIds)) {
            $nomeEsp = Capsule::selectOne(
                "SELECT nome FROM especialidades WHERE id = ? LIMIT 1",
                [$espIds[0]]
            );
            if ($nomeEsp) {
                $this->mutate("UPDATE profissionais SET especialidade = ? WHERE id = ?", [$nomeEsp->nome, $id]);
            }
        }

        $this->audit('ALTERACAO_DADOS', 'profissionais', $id);
        $this->redirectBack('/profissionais', 'Profissional atualizado.');
    }

    public function deleteProfissional($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM profissionais WHERE id = ?", [$id]);
        $this->redirectBack('/profissionais', 'Profissional removido.');
    }

    // ── CRUD Pacientes ─────────────────────────────────────────────────────────

    public function updatePaciente($id)
    {
        $this->validateCsrf();
        $role       = ($_SESSION['user_role'] ?? null);
        $pacienteId = ($_SESSION['paciente_id'] ?? null);

        $isProprioPaciente = ($role === 'paciente' && (int)$pacienteId === (int)$id);

        if ($role !== 'gestor' && !$isProprioPaciente) { \redirect('/'); exit; }

        $this->ensurePacienteIdentidadeCols();

        // CPF, RG e data_nascimento são imutáveis após preenchidos
        $atual = Capsule::selectOne("SELECT cpf, rg, data_nascimento FROM pacientes WHERE id = ? LIMIT 1", [(int)$id]);
        $cpf          = $atual && $atual->cpf           ? $atual->cpf           : ($_POST['cpf']           ?? null);
        $rg           = $atual && $atual->rg            ? $atual->rg            : ($_POST['rg']            ?? null);
        $dataNasc     = $atual && $atual->data_nascimento ? $atual->data_nascimento : ($_POST['data_nascimento'] ?? null);

        $this->mutate(
            "UPDATE pacientes SET nome=?, cpf=?, cartao_sus=?, data_nascimento=?, sexo=?, bairro=?, telefone=?,
              cep=?, logradouro=?, numero=?, complemento=?, municipio=?, uf=?,
              nome_emergencia=?, telefone_emergencia=?, plano_saude=?,
              rg=?, rg_orgao=?, rg_uf=?
             WHERE id=?",
            [$_POST['nome'] ?? '', $cpf, $_POST['cartao_sus'] ?? null,
             $dataNasc, $_POST['sexo'] ?? null,
             $_POST['bairro'] ?? null, $_POST['telefone'] ?? null,
             $_POST['cep'] ?? null, $_POST['logradouro'] ?? null, $_POST['numero'] ?? null,
             $_POST['complemento'] ?? null, $_POST['municipio'] ?? 'ITAPETININGA',
             $_POST['uf'] ?? 'SP',
             $_POST['nome_emergencia'] ?? null, $_POST['telefone_emergencia'] ?? null, $_POST['plano_saude'] ?? null,
             $rg, $_POST['rg_orgao'] ?? null, $_POST['rg_uf'] ?? null, $id]
        );
        $this->audit('ALTERACAO_DADOS', 'pacientes', (int)$id);
        $redirect = $isProprioPaciente ? '/pacientes/' . $id : '/pacientes';
        $this->redirectBack($redirect, 'Dados atualizados com sucesso.');
    }

    public function updateDadosClinicos($id)
    {
        $this->validateCsrf();
        $role   = ($_SESSION['user_role'] ?? null);
        $profId = ($_SESSION['profissional_id'] ?? null);

        // Apenas gestor ou médico com relação clínica com este paciente
        if ($role === 'gestor') {
            // permitido
        } elseif ($role === 'medico') {
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [$id, $profId]
            );
            if (!$relacao) { \redirect('/pacientes'); exit; }
        } else {
            \redirect('/'); exit;
        }

        $this->mutate(
            "UPDATE pacientes SET tipo_sanguineo=?, alergias=?, medicamentos_uso=?, observacoes=? WHERE id=?",
            [
                $_POST['tipo_sanguineo']   ?: null,
                $_POST['alergias']         ?: null,
                $_POST['medicamentos_uso'] ?: null,
                $_POST['observacoes']      ?: null,
                $id,
            ]
        );

        $this->audit('ALTERACAO_DADOS_CLINICOS', 'pacientes', (int)$id);
        $this->redirectBack('/pacientes/' . $id, 'Dados clínicos atualizados com sucesso.');
    }

    public function verificarIdentidade($id)
    {
        $this->validateCsrf();
        $role   = ($_SESSION['user_role'] ?? null);
        $profId = ($_SESSION['profissional_id'] ?? null);
        $userId = ($_SESSION['user_id'] ?? null);

        if ($role === 'gestor') {
            // permitido
        } elseif ($role === 'medico') {
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [$id, $profId]
            );
            if (!$relacao) { \redirect('/pacientes'); exit; }
        } else {
            \redirect('/'); exit;
        }

        $this->ensurePacienteIdentidadeCols();
        $this->mutate(
            "UPDATE pacientes SET identidade_verificada = 1, identidade_verificada_por = ?, identidade_verificada_em = datetime('now') WHERE id = ?",
            [$userId, $id]
        );
        $this->audit('VERIFICACAO_IDENTIDADE', 'pacientes', (int)$id);
        $this->redirectBack('/pacientes/' . $id, 'Identidade verificada e registrada com sucesso.');
    }

    public function deletePaciente($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM pacientes WHERE id = ?", [$id]);
        $this->redirectBack('/pacientes', 'Paciente removido.');
    }

    // ── CRUD Consultas ─────────────────────────────────────────────────────────

    public function storeConsulta()
    {
        $this->requireGestor();
        $this->validateCsrf();
        $data = str_replace('T', ' ', $_POST['data'] ?? date('Y-m-d H:i')) . ':00';
        $this->mutate(
            "INSERT INTO consultas (paciente_id, profissional_id, estabelecimento_id, data, especialidade, status) VALUES (?, ?, ?, ?, ?, ?)",
            [$_POST['paciente_id'] ?? null, $_POST['profissional_id'] ?? null,
             $_POST['estabelecimento_id'] ?? null, $data,
             $_POST['especialidade'] ?? '', $_POST['status'] ?? 'Agendado']
        );
        $this->redirectBack('/consultas', 'Consulta agendada com sucesso.');
    }

    public function updateConsulta($id)
    {
        $this->requireGestorOrMedico();
        $this->validateCsrf();
        $role = ($_SESSION['user_role'] ?? null);
        $this->ensureConsultaCols();

        $consulta = Capsule::selectOne("SELECT * FROM consultas WHERE id = ? LIMIT 1", [(int)$id]);
        if (!$consulta) {
            $this->redirectBack('/consultas', 'Consulta não encontrada.', false);
            return;
        }

        $novoStatus = $_POST['status'] ?? 'Agendado';
        $resultado  = trim($_POST['resultado'] ?? '') ?: null;

        if ($role === 'medico') {
            $profId     = (int)($_SESSION['profissional_id'] ?? 0);
            $statusAtual = $consulta->status;

            // Verificar posse da consulta
            if ($consulta->profissional_id === null && $statusAtual === 'Solicitado') {
                // Médico pode assumir se atende a especialidade e o estabelecimento
                $atendEsp = (bool)$this->scalar(
                    "SELECT COUNT(*) FROM profissional_especialidades pe
                     JOIN especialidades e ON e.id = pe.especialidade_id
                     WHERE pe.profissional_id = ? AND e.nome = ?",
                    [$profId, $consulta->especialidade]
                );
                $atendEst = (bool)$this->scalar(
                    "SELECT COUNT(*) FROM profissional_estabelecimentos pest
                     WHERE pest.profissional_id = ? AND pest.estabelecimento_id = ? AND pest.ativo = 1",
                    [$profId, $consulta->estabelecimento_id]
                );
                if (!$atendEsp || !$atendEst) {
                    $this->redirectBack('/consultas', 'Você não atende esta especialidade ou estabelecimento.', false);
                    return;
                }
            } elseif ((int)$consulta->profissional_id !== $profId) {
                $this->redirectBack('/consultas', 'Você não tem permissão para alterar esta consulta.', false);
                return;
            }

            // Máquina de estados para médico
            $transitions = [
                'Solicitado' => ['Agendado', 'Cancelado'],
                'Pendente'   => ['Agendado', 'Cancelado'],
                'Agendado'   => ['Confirmado', 'Cancelado'],
                'Confirmado' => ['Realizado', 'Cancelado'],
                'Realizado'  => [],
                'Cancelado'  => [],
            ];
            $permitidos = $transitions[$statusAtual] ?? [];
            if (!in_array($novoStatus, $permitidos)) {
                $this->redirectBack('/consultas', "Transição de '{$statusAtual}' para '{$novoStatus}' não é permitida.", false);
                return;
            }

            $data = str_replace('T', ' ', $_POST['data'] ?? date('Y-m-d H:i')) . ':00';

            if ($novoStatus === 'Realizado') {
                $this->mutate(
                    "UPDATE consultas SET status=?, data=?, profissional_id=?, resultado=?, realizado_em=datetime('now') WHERE id=?",
                    [$novoStatus, $data, $profId, $resultado, $id]
                );
                $this->audit('CONSULTA_REALIZADA', 'consultas', (int)$id,
                    "Marcada como realizada pelo médico. Status anterior: {$statusAtual}. Resultado: " . ($resultado ? mb_substr($resultado, 0, 120) : '(sem registro)'));
            } else {
                $this->mutate(
                    "UPDATE consultas SET status=?, data=?, profissional_id=? WHERE id=?",
                    [$novoStatus, $data, $profId, $id]
                );
                $this->audit('ALTERACAO_CONSULTA', 'consultas', (int)$id,
                    "Status: {$statusAtual} → {$novoStatus}");
            }
        } else {
            // Gestor: edição completa (controle operacional)
            $statusAtual = $consulta->status;
            $data = str_replace('T', ' ', $_POST['data'] ?? date('Y-m-d H:i')) . ':00';

            if ($novoStatus === 'Realizado' && $consulta->realizado_em === null) {
                $this->mutate(
                    "UPDATE consultas SET paciente_id=?, profissional_id=?, estabelecimento_id=?, data=?, especialidade=?, status=?, resultado=?, realizado_em=datetime('now') WHERE id=?",
                    [$_POST['paciente_id'] ?? null, $_POST['profissional_id'] ?? null,
                     $_POST['estabelecimento_id'] ?? null, $data,
                     $_POST['especialidade'] ?? '', $novoStatus, $resultado, $id]
                );
            } else {
                $this->mutate(
                    "UPDATE consultas SET paciente_id=?, profissional_id=?, estabelecimento_id=?, data=?, especialidade=?, status=?, resultado=? WHERE id=?",
                    [$_POST['paciente_id'] ?? null, $_POST['profissional_id'] ?? null,
                     $_POST['estabelecimento_id'] ?? null, $data,
                     $_POST['especialidade'] ?? '', $novoStatus, $resultado, $id]
                );
            }
            $this->audit('ALTERACAO_CONSULTA', 'consultas', (int)$id,
                "Status: {$statusAtual} → {$novoStatus}");
        }

        $redirect = isset($_SERVER['HTTP_REFERER']) && str_contains($_SERVER['HTTP_REFERER'], '/pacientes/')
            ? parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH)
            : '/consultas';
        $this->redirectBack($redirect, 'Consulta atualizada.');
    }

    public function deleteConsulta($id)
    {
        $this->requireGestor();
        $this->validateCsrf();
        $this->mutate("DELETE FROM consultas WHERE id = ?", [$id]);
        $this->redirectBack('/consultas', 'Consulta removida.');
    }

    // ── Evoluções Clínicas ─────────────────────────────────────────────────────

    public function storeEvolucaoClinica($id)
    {
        $this->requireGestorOrMedico();
        $this->validateCsrf();

        $pacienteId = (int)$id;
        $role       = ($_SESSION['user_role'] ?? null);
        $profId     = ($role === 'medico') ? (int)($_SESSION['profissional_id'] ?? 0) : null;
        $userId     = (int)($_SESSION['user_id'] ?? 0);

        // Médico precisa ter ao menos uma consulta com o paciente
        if ($role === 'medico') {
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [$pacienteId, $profId]
            );
            if (!$relacao) {
                $this->redirectBack('/pacientes/' . $pacienteId, 'Sem relação clínica com este paciente.', false);
                return;
            }
        }

        $tipoSanguineo = trim($_POST['tipo_sanguineo'] ?? '') ?: null;
        $alergias      = trim($_POST['alergias']      ?? '') ?: null;
        $medicamentos  = trim($_POST['medicamentos']  ?? '') ?: null;
        $observacoes   = trim($_POST['observacoes']   ?? '') ?: null;
        $documentoId   = !empty($_POST['documento_id']) ? (int)$_POST['documento_id'] : null;

        $now = date('Y-m-d H:i:s');

        $this->mutate(
            "INSERT INTO evolucoes_clinicas
                (paciente_id, profissional_id, tipo_sanguineo, alergias, medicamentos, observacoes, documento_id, editado_de, created_at, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, NULL, ?, ?)",
            [$pacienteId, $profId, $tipoSanguineo, $alergias, $medicamentos, $observacoes, $documentoId, $now, $userId]
        );

        $this->audit('NOVA_EVOLUCAO', 'evolucoes_clinicas', 0, "Evolução registrada para paciente {$pacienteId}");
        $this->redirectBack('/pacientes/' . $pacienteId, 'Evolução clínica registrada.');
    }

    public function editarEvolucaoClinica($evoId)
    {
        $this->requireGestorOrMedico();
        $this->validateCsrf();

        $evo = Capsule::selectOne("SELECT * FROM evolucoes_clinicas WHERE id = ? LIMIT 1", [(int)$evoId]);
        if (!$evo) {
            $this->redirectBack('/pacientes', 'Evolução não encontrada.', false);
            return;
        }

        $role   = ($_SESSION['user_role'] ?? null);
        $profId = ($role === 'medico') ? (int)($_SESSION['profissional_id'] ?? 0) : null;
        $userId = (int)($_SESSION['user_id'] ?? 0);

        // Médico precisa ter relação clínica com o paciente
        if ($role === 'medico') {
            $relacao = $this->scalar(
                "SELECT COUNT(*) FROM consultas WHERE paciente_id = ? AND profissional_id = ?",
                [(int)$evo->paciente_id, $profId]
            );
            if (!$relacao) {
                $this->redirectBack('/pacientes/' . $evo->paciente_id, 'Sem relação clínica com este paciente.', false);
                return;
            }
        }

        // Encontrar o id root (editado_de pode já ser uma versão, precisamos do root original)
        $rootId = $evo->editado_de ? (int)$evo->editado_de : (int)$evo->id;

        $tipoSanguineo = trim($_POST['tipo_sanguineo'] ?? '') ?: null;
        $alergias      = trim($_POST['alergias']      ?? '') ?: null;
        $medicamentos  = trim($_POST['medicamentos']  ?? '') ?: null;
        $observacoes   = trim($_POST['observacoes']   ?? '') ?: null;
        $documentoId   = !empty($_POST['documento_id']) ? (int)$_POST['documento_id'] : null;

        $now = date('Y-m-d H:i:s');

        // Criar nova versão — NÃO modifica a linha original
        $this->mutate(
            "INSERT INTO evolucoes_clinicas
                (paciente_id, profissional_id, tipo_sanguineo, alergias, medicamentos, observacoes, documento_id, editado_de, created_at, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
            [(int)$evo->paciente_id, $profId, $tipoSanguineo, $alergias, $medicamentos, $observacoes, $documentoId, $rootId, $now, $userId]
        );

        $this->audit('EDICAO_EVOLUCAO', 'evolucoes_clinicas', (int)$evoId,
            "Nova versão criada (root: {$rootId}) por user {$userId}");
        $this->redirectBack('/pacientes/' . $evo->paciente_id, 'Evolução clínica atualizada.');
    }
}
