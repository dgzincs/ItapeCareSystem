@section('title', 'Meu Perfil')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto max-w-xl mx-auto w-full">

    <div>
        <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Meu Perfil</h1>
        <p class="text-sm text-slate-400 mt-0.5">Informações da sua conta</p>
    </div>

    @if(isset($success))
    <div class="px-4 py-3 rounded-lg bg-green-50 border border-green-100 text-green-700 text-sm">{{ $success }}</div>
    @endif
    @if(isset($error))
    <div class="px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">{{ $error }}</div>
    @endif

    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
        <h2 class="text-base font-semibold text-neutral-800">Dados da conta</h2>

        <div class="space-y-1">
            <p class="text-xs text-slate-400 uppercase tracking-wider">Nome</p>
            <p class="text-sm font-medium text-neutral-800">{{ $user->name ?? '—' }}</p>
        </div>

        <div class="space-y-1">
            <p class="text-xs text-slate-400 uppercase tracking-wider">E-mail</p>
            <p class="text-sm font-medium text-neutral-800">{{ $user->email ?? '—' }}</p>
        </div>

        <div class="space-y-1">
            <p class="text-xs text-slate-400 uppercase tracking-wider">Perfil de acesso</p>
            <span class="inline-block px-2.5 py-1 rounded-full text-xs font-medium
                {{ ($user->role ?? '') === 'gestor' ? 'bg-blue-50 text-blue-700' : 'bg-green-50 text-green-700' }}">
                {{ ucfirst($user->role ?? '—') }}
            </span>
        </div>
    </section>

    @if(($sessionRole ?? null) === 'paciente' && ($sessionPacId ?? null))
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Meu Cadastro de Paciente</h2>
        <p class="text-sm text-slate-500 mb-4">Acesse seu prontuário, histórico de consultas e documentos enviados.</p>
        <div class="flex gap-3">
            <a href="/pacientes/{{ ($sessionPacId ?? null) }}"
                class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                Ver meu prontuário
            </a>
            <a href="/consultas/agendar"
                class="px-4 py-2 border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
                Agendar consulta
            </a>
        </div>
    </section>
    @endif

    {{-- Trocar senha --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Trocar senha</h2>
        <form method="POST" action="/perfil/senha" class="space-y-4">
            {!! csrf_field() !!}
            <div>
                <label class="block text-xs text-slate-500 mb-1">Senha atual</label>
                <input type="password" name="senha_atual" required
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Nova senha</label>
                <input type="password" name="senha_nova" required minlength="8"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Confirmar nova senha</label>
                <input type="password" name="senha_confirmacao" required minlength="8"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
            </div>
            <button type="submit"
                class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                Alterar senha
            </button>
        </form>
    </section>

    {{-- Direitos LGPD: solicitar exclusão de dados (Art. 18) --}}
    @if(in_array(($sessionRole ?? null), ['paciente', 'medico']))
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-base font-semibold text-neutral-800 mb-1 flex items-center gap-2">
            <svg class="size-4 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/>
            </svg>
            Seus Direitos — LGPD
        </h2>
        <p class="text-xs text-slate-500 mb-4">Conforme o Art. 18 da Lei 13.709/2018, você pode solicitar a exclusão ou anonimização dos seus dados pessoais.</p>

        @if(isset($exclusaoSolicitada) && $exclusaoSolicitada)
        <div class="px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
            Sua solicitação de exclusão foi registrada em <strong>{{ date('d/m/Y', strtotime($exclusaoSolicitada)) }}</strong> e está sendo analisada pelo gestor.
        </div>
        @else
        <button onclick="document.getElementById('modal-solicitar-exclusao').showModal()"
            class="px-4 py-2 border border-red-200 text-red-600 text-sm font-medium rounded-lg hover:bg-red-50 transition-colors">
            Solicitar exclusão dos meus dados
        </button>
        @endif
    </section>
    @endif

</div>

{{-- Modal: Solicitar Exclusão --}}
<dialog id="modal-solicitar-exclusao" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-2">Solicitar Exclusão de Dados</h3>
        <p class="text-sm text-slate-500 mb-1">Ao confirmar, sua solicitação será enviada ao gestor para análise.</p>
        <p class="text-xs text-slate-400 mb-4">Dados obrigatórios por lei (ex: prontuário médico) serão anonimizados, não apagados completamente, conforme a Lei CFM 1.638/2002.</p>
        <form method="POST" action="/perfil/solicitar-exclusao" class="space-y-3">
            {!! csrf_field() !!}
            <textarea name="motivo" rows="3" placeholder="Motivo da solicitação (opcional)"
                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-red-300 resize-none"></textarea>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Confirmar solicitação</button>
            </div>
        </form>
    </div>
</dialog>

@endsection
