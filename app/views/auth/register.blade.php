@section('title', 'Criar Conta — ItapeCare')
@extends('layouts.auth')
@section('content')

<div class="w-full max-w-sm mx-auto">

    {{-- Logo --}}
    <div class="flex flex-col items-center mb-8">
        <div class="flex items-center gap-3 mb-2">
            <svg width="40" height="40" viewBox="0 0 36 36" fill="none">
                <rect width="36" height="36" rx="10" fill="#1594df"/>
                <rect x="7" y="15" width="22" height="6" rx="2" fill="white"/>
                <rect x="15" y="7" width="6" height="22" rx="2" fill="white"/>
                <circle cx="18" cy="18" r="2.5" fill="#38aef2"/>
            </svg>
            <div>
                <p class="text-2xl font-bold text-neutral-900 tracking-tight leading-none">ItapeCare</p>
                <p class="text-[10px] text-neutral-400 uppercase tracking-widest mt-1">Gestão de Saúde</p>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-2">Crie sua conta para acessar o sistema</p>
    </div>

    {{-- Card --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">

        @if(isset($error))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">
            {{ $error }}
        </div>
        @endif

        {{-- Tabs --}}
        <div class="flex rounded-lg border border-slate-200 p-1 gap-1 mb-6">
            <button type="button" id="tab-paciente"
                onclick="selectRole('paciente')"
                class="flex-1 py-2 text-sm font-medium rounded-md transition-colors tab-btn tab-active">
                Paciente
            </button>
            <button type="button" id="tab-medico"
                onclick="selectRole('medico')"
                class="flex-1 py-2 text-sm font-medium rounded-md transition-colors tab-btn">
                Médico
            </button>
        </div>

        <form action="/auth/register" method="POST" class="space-y-4" id="register-form">
            {!! csrf_field() !!}
            <input type="hidden" name="role" id="input-role" value="{{ $role ?? 'paciente' }}">

            {{-- Nome --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nome completo</label>
                <input type="text" name="name" value="{{ $name ?? '' }}" required placeholder="Seu nome completo"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
            </div>

            {{-- E-mail --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">E-mail</label>
                <input type="email" name="email" value="{{ $email ?? '' }}" required placeholder="seu@email.com"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
            </div>

            {{-- CPF --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">CPF</label>
                <input type="text" name="cpf" id="cpf-input" value="{{ $cpf ?? '' }}" required
                    placeholder="000.000.000-00" maxlength="14"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
                <p id="cpf-msg" class="text-xs mt-1 hidden"></p>
            </div>

            {{-- CRM + especialidades + estabelecimentos (médico) --}}
            <div id="crm-section" class="hidden space-y-4">
                {{-- CRM --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">CRM</label>
                    <div class="flex gap-2">
                        <input type="text" id="crm-numero" placeholder="123456" maxlength="6"
                            class="flex-1 px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition"
                            oninput="this.value=this.value.replace(/\D/g,''); montarCrm()">
                        <select id="crm-uf"
                            class="w-24 px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition"
                            onchange="montarCrm()">
                            @foreach(['AC','AL','AM','AP','BA','CE','DF','ES','GO','MA','MG','MS','MT','PA','PB','PE','PI','PR','RJ','RN','RO','RR','RS','SC','SE','SP','TO'] as $uf)
                            <option value="{{ $uf }}" {{ $uf === 'SP' ? 'selected' : '' }}>{{ $uf }}</option>
                            @endforeach
                        </select>
                        <input type="hidden" name="crm" id="crm-hidden" value="{{ $crm ?? '' }}">
                    </div>
                    <p id="crm-msg" class="text-xs mt-1 text-slate-400">Formato: número + estado (ex: 123456/SP)</p>
                </div>

                {{-- Especialidades --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Especialidades <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-slate-200 rounded-lg divide-y divide-slate-100 max-h-40 overflow-y-auto">
                        @foreach($especialidades ?? [] as $esp)
                        <label class="flex items-center gap-3 px-3 py-2 cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="checkbox" name="especialidades[]" value="{{ $esp->id }}"
                                {{ in_array($esp->id, $old_especialidades ?? []) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 accent-[#1594df]">
                            <span class="text-sm text-slate-700">{{ $esp->nome }}</span>
                        </label>
                        @endforeach
                    </div>
                    <p id="esp-msg" class="text-xs mt-1 hidden text-red-500">Selecione pelo menos uma especialidade.</p>
                </div>

                {{-- Estabelecimentos --}}
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">
                        Estabelecimentos de atuação <span class="text-red-500">*</span>
                    </label>
                    <div class="border border-slate-200 rounded-lg divide-y divide-slate-100 max-h-40 overflow-y-auto">
                        @foreach($estabelecimentos ?? [] as $est)
                        <label class="flex items-center gap-3 px-3 py-2 cursor-pointer hover:bg-slate-50 transition-colors">
                            <input type="checkbox" name="estabelecimentos[]" value="{{ $est->id }}"
                                {{ in_array($est->id, $old_estabelecimentos ?? []) ? 'checked' : '' }}
                                class="h-4 w-4 rounded border-slate-300 accent-[#1594df]">
                            <span class="text-sm text-slate-700">{{ $est->nome }}</span>
                        </label>
                        @endforeach
                    </div>
                    <p id="est-msg" class="text-xs mt-1 hidden text-red-500">Selecione pelo menos um estabelecimento.</p>
                </div>
            </div>

            {{-- Campos extras do paciente --}}
            <div id="paciente-section">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nascimento</label>
                        <input type="date" name="data_nascimento" value="{{ $data_nascimento ?? '' }}"
                            class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Sexo</label>
                        <select name="sexo"
                            class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
                            <option value="">—</option>
                            <option value="M" {{ ($sexo ?? '') === 'M' ? 'selected' : '' }}>Masculino</option>
                            <option value="F" {{ ($sexo ?? '') === 'F' ? 'selected' : '' }}>Feminino</option>
                            <option value="O" {{ ($sexo ?? '') === 'O' ? 'selected' : '' }}>Outro</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Senha --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Senha</label>
                <input type="password" name="password" id="password" required placeholder="Mínimo 8 caracteres"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
            </div>

            {{-- Confirmar senha --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Confirmar senha</label>
                <input type="password" name="password_confirmation" id="password-confirm" required placeholder="Repita a senha"
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] transition">
                <p id="pass-msg" class="text-xs mt-1 hidden"></p>
            </div>

            {{-- Consentimento granular LGPD --}}
            <div class="pt-1">
                <p class="text-xs font-medium text-slate-600 mb-2">
                    Consentimentos exigidos pela LGPD —
                    <a href="/auth/terms/view" target="_blank" class="text-[#1594df] hover:underline">ler Política de Privacidade</a>
                </p>
                <div class="divide-y divide-slate-100 border border-slate-100 rounded-lg overflow-hidden">
                    <label class="flex items-start gap-3 cursor-pointer px-3 py-2.5 hover:bg-slate-50 transition-colors">
                        <input type="checkbox" name="aceite_dados_basicos" value="1" required
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                        <span class="text-xs text-slate-600">
                            Concordo com o tratamento dos meus <strong>dados básicos de identificação</strong>
                            (nome, CPF, e-mail, endereço) para acesso ao sistema e prestação de serviços de saúde. *
                        </span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer px-3 py-2.5 hover:bg-slate-50 transition-colors">
                        <input type="checkbox" name="aceite_dados_saude" value="1" required
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                        <span class="text-xs text-slate-600">
                            Concordo com o tratamento dos meus <strong>dados sensíveis de saúde</strong>
                            (alergias, medicamentos, histórico clínico), conforme Art. 11, II da LGPD, para continuidade do cuidado médico. *
                        </span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer px-3 py-2.5 hover:bg-slate-50 transition-colors">
                        <input type="checkbox" name="aceite_compartilhamento" value="1" required
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                        <span class="text-xs text-slate-600">
                            Autorizo o <strong>compartilhamento dos meus dados</strong> com profissionais de saúde
                            vinculados ao meu atendimento na Secretaria Municipal de Saúde de Itapetininga. *
                        </span>
                    </label>
                    <label class="flex items-start gap-3 cursor-pointer px-3 py-2.5 hover:bg-slate-50 transition-colors">
                        <input type="checkbox" name="maior_idade" value="1" required
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#1594df] shrink-0">
                        <span class="text-xs text-slate-600">
                            Declaro que tenho 18 anos ou mais, ou sou responsável legal pelo titular menor de idade. *
                        </span>
                    </label>
                </div>
            </div>

            <button type="submit" id="submit-btn"
                class="w-full bg-[#1594df] hover:bg-[#1280c4] text-white font-semibold py-2.5 px-4
                       rounded-lg text-sm transition-colors focus:outline-none focus:ring-2
                       focus:ring-[#1594df]/40">
                Criar conta
            </button>

        </form>
    </div>

    <p class="text-center text-sm text-slate-500 mt-5">
        Já tem uma conta?
        <a href="/auth/login" class="text-[#1594df] hover:underline font-medium">Entrar</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-4">
        Itapetininga · Secretaria Municipal de Saúde
    </p>

</div>

<style>
.tab-btn { color: #64748b; }
.tab-active { background: #1594df; color: white; }
</style>

<script>
// ── Tabs ──────────────────────────────────────────────────────────────────────
function selectRole(role) {
    document.getElementById('input-role').value = role;
    document.getElementById('tab-paciente').classList.toggle('tab-active', role === 'paciente');
    document.getElementById('tab-medico').classList.toggle('tab-active', role === 'medico');
    document.getElementById('crm-section').classList.toggle('hidden', role !== 'medico');
    document.getElementById('paciente-section').classList.toggle('hidden', role !== 'paciente');
}

// Restore role tab if server returned error with old input
(function() {
    const role = document.getElementById('input-role').value;
    if (role === 'medico') selectRole('medico');
})();

// ── CRM ───────────────────────────────────────────────────────────────────────
function montarCrm() {
    const num = document.getElementById('crm-numero').value;
    const uf  = document.getElementById('crm-uf').value;
    const crm = num && uf ? num + '/' + uf : '';
    document.getElementById('crm-hidden').value = crm;
}

// ── CPF mask ──────────────────────────────────────────────────────────────────
const cpfInput = document.getElementById('cpf-input');
cpfInput.addEventListener('input', function() {
    let v = this.value.replace(/\D/g, '').substring(0, 11);
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    this.value = v;
    if (this.value.length === 14) validarCpfUI();
    else ocultarMsg('cpf-msg');
});
cpfInput.addEventListener('blur', validarCpfUI);

// ── CPF validação (algoritmo) ─────────────────────────────────────────────────
function validarCpf(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if (cpf.length !== 11) return false;
    if (/^(\d)\1{10}$/.test(cpf)) return false;
    let soma = 0, r;
    for (let i = 0; i < 9; i++) soma += parseInt(cpf[i]) * (10 - i);
    r = soma % 11; let d1 = r < 2 ? 0 : 11 - r;
    if (parseInt(cpf[9]) !== d1) return false;
    soma = 0;
    for (let i = 0; i < 10; i++) soma += parseInt(cpf[i]) * (11 - i);
    r = soma % 11; let d2 = r < 2 ? 0 : 11 - r;
    return parseInt(cpf[10]) === d2;
}

function validarCpfUI() {
    const val = cpfInput.value;
    if (!val) return;
    const ok = validarCpf(val);
    mostrarMsg('cpf-msg', ok ? 'CPF válido.' : 'CPF inválido.', ok ? 'text-green-600' : 'text-red-500');
}

// ── Senha match ───────────────────────────────────────────────────────────────
document.getElementById('password-confirm').addEventListener('input', function() {
    const pass = document.getElementById('password').value;
    const conf = this.value;
    if (!conf) { ocultarMsg('pass-msg'); return; }
    const ok = pass === conf;
    mostrarMsg('pass-msg', ok ? 'Senhas conferem.' : 'Senhas não conferem.', ok ? 'text-green-600' : 'text-red-500');
});

// ── Submit guard ──────────────────────────────────────────────────────────────
document.getElementById('register-form').addEventListener('submit', function(e) {
    const cpf  = cpfInput.value;
    const pass = document.getElementById('password').value;
    const conf = document.getElementById('password-confirm').value;
    const role = document.getElementById('input-role').value;

    if (!validarCpf(cpf)) {
        e.preventDefault();
        mostrarMsg('cpf-msg', 'CPF inválido. Verifique antes de continuar.', 'text-red-500');
        cpfInput.focus();
        return;
    }
    if (pass !== conf) {
        e.preventDefault();
        mostrarMsg('pass-msg', 'As senhas não conferem.', 'text-red-500');
        document.getElementById('password-confirm').focus();
        return;
    }
    if (role === 'medico' && !document.getElementById('crm-numero').value) {
        e.preventDefault();
        const msg = document.getElementById('crm-msg');
        msg.textContent = 'Informe o número do CRM.';
        msg.className = 'text-xs mt-1 text-red-500';
        return;
    }
    if (role === 'medico') {
        const espChecked = document.querySelectorAll('input[name="especialidades[]"]:checked').length > 0;
        if (!espChecked) {
            e.preventDefault();
            document.getElementById('esp-msg').classList.remove('hidden');
            return;
        }
        const estChecked = document.querySelectorAll('input[name="estabelecimentos[]"]:checked').length > 0;
        if (!estChecked) {
            e.preventDefault();
            document.getElementById('est-msg').classList.remove('hidden');
            return;
        }
    }
});

// ── Helpers ───────────────────────────────────────────────────────────────────
function mostrarMsg(id, texto, cor) {
    const el = document.getElementById(id);
    el.textContent = texto;
    el.className = 'text-xs mt-1 ' + cor;
    el.classList.remove('hidden');
}
function ocultarMsg(id) {
    document.getElementById(id).classList.add('hidden');
}
</script>

@endsection
