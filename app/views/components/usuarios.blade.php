@section('title', 'Usuários')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Usuários do Sistema</h1>
            <p class="text-sm text-slate-400 mt-0.5">Gestores, médicos e pacientes com acesso ao ItapeCare</p>
        </div>
        <button onclick="document.getElementById('modal-create-user').showModal()"
            class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">
            + Novo Usuário
        </button>
    </div>

    {{-- Resumo por papel --}}
    @php
        $porRole = collect($usuarios)->groupBy('role');
    @endphp
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-blue-500">
            <p class="text-sm text-slate-500">Gestores</p>
            <p class="text-3xl font-bold text-blue-600 mt-1">{{ $porRole->get('gestor', collect())->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Médicos</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">{{ $porRole->get('medico', collect())->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-green-500">
            <p class="text-sm text-slate-500">Pacientes</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $porRole->get('paciente', collect())->count() }}</p>
        </div>
    </div>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">E-mail</th>
                        <th class="px-4 py-3 font-semibold">Papel</th>
                        <th class="px-4 py-3 font-semibold">Vínculo</th>
                        <th class="px-4 py-3 font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($usuarios as $u)
                    @php
                        $roleBadge = match($u->role) {
                            'gestor'   => 'bg-blue-50 text-blue-700',
                            'medico'   => 'bg-sky-50 text-sky-700',
                            'paciente' => 'bg-green-50 text-green-700',
                            default    => 'bg-slate-100 text-slate-500',
                        };
                        $roleLabel = match($u->role) {
                            'gestor'   => 'Gestor',
                            'medico'   => 'Médico',
                            'paciente' => 'Paciente',
                            default    => ucfirst($u->role),
                        };
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $u->name }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500 font-mono">{{ $u->email }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $roleBadge }}">{{ $roleLabel }}</span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            @if($u->role === 'medico' && $u->profissional_nome)
                            <a href="/profissionais/{{ $u->profissional_id }}" class="text-[#1594df] hover:underline">{{ $u->profissional_nome }}</a>
                            @elseif($u->role === 'paciente' && $u->paciente_nome)
                            <a href="/pacientes/{{ $u->paciente_id }}" class="text-[#1594df] hover:underline">{{ $u->paciente_nome }}</a>
                            @else
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                @if(!empty($u->exclusao_solicitada_at))
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-red-50 text-red-600 text-[10px] font-medium mr-1" title="Exclusão solicitada">⚠</span>
                                @endif
                                <button onclick="document.getElementById('modal-edit-user-{{ $u->id }}').showModal()" title="Editar usuário"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                @if($u->id != session()->get('user_id'))
                                @if(!empty($u->exclusao_solicitada_at))
                                <button onclick="document.getElementById('modal-anon-user-{{ $u->id }}').showModal()" title="Anonimizar dados"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-orange-500 hover:bg-orange-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88"/>
                                    </svg>
                                </button>
                                @endif
                                <button onclick="document.getElementById('modal-del-user-{{ $u->id }}').showModal()" title="Excluir usuário"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <dialog id="modal-edit-user-{{ $u->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800">Editar Usuário</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <form method="POST" action="/usuarios/{{ $u->id }}/update" class="space-y-3">
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                                    <input type="text" name="name" value="{{ $u->name }}" required
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">E-mail *</label>
                                    <input type="email" name="email" value="{{ $u->email }}" required
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                                    <input type="text" name="cpf"
                                        value="{{ $u->cpf ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $u->cpf) : '' }}"
                                        placeholder="000.000.000-00" maxlength="14"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 cpf-mask">
                                    <p class="text-[10px] text-slate-400 mt-0.5">Médico com CPF é vinculado automaticamente ao profissional correspondente.</p>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Papel</label>
                                    <select name="role" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        <option value="gestor"   {{ $u->role === 'gestor'   ? 'selected' : '' }}>Gestor</option>
                                        <option value="medico"   {{ $u->role === 'medico'   ? 'selected' : '' }}>Médico</option>
                                        <option value="paciente" {{ $u->role === 'paciente' ? 'selected' : '' }}>Paciente</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Vínculo com Profissional (se Médico)</label>
                                    <select name="profissional_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        <option value="">— Nenhum —</option>
                                        @foreach($profissionaisLista as $pr)
                                        <option value="{{ $pr->id }}" {{ $u->profissional_id == $pr->id ? 'selected' : '' }}>
                                            {{ $pr->nome }} ({{ $pr->especialidade }})
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Vínculo com Paciente (se Paciente)</label>
                                    <select name="paciente_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        <option value="">— Nenhum —</option>
                                        @foreach($pacientesLista as $pac)
                                        <option value="{{ $pac->id }}" {{ $u->paciente_id == $pac->id ? 'selected' : '' }}>
                                            {{ $pac->nome }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Nova senha <span class="text-slate-400">(deixe vazio para não alterar)</span></label>
                                    <input type="password" name="password" placeholder="••••••••"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                <div class="flex justify-end gap-3 pt-2">
                                    <button type="button" onclick="this.closest('dialog').close()"
                                        class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Salvar</button>
                                </div>
                            </form>
                        </div>
                    </dialog>

                    {{-- Anonimizar Modal (LGPD) --}}
                    @if(!empty($u->exclusao_solicitada_at))
                    <dialog id="modal-anon-user-{{ $u->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
                        <div class="p-6">
                            <h3 class="text-base font-semibold text-neutral-800 mb-1">Anonimizar Dados</h3>
                            <p class="text-xs text-slate-500 mb-1">Solicitado em: {{ date('d/m/Y', strtotime($u->exclusao_solicitada_at)) }}</p>
                            @if($u->exclusao_motivo ?? false)
                            <p class="text-xs text-slate-400 mb-3">Motivo: {{ $u->exclusao_motivo }}</p>
                            @endif
                            <p class="text-xs text-amber-700 bg-amber-50 rounded-lg px-3 py-2 mb-4">
                                Os dados pessoais (nome, CPF, contatos) serão anonimizados. O histórico clínico é preservado por obrigação legal (CFM 1.638/2002).
                            </p>
                            <div class="flex justify-end gap-3">
                                <button type="button" onclick="this.closest('dialog').close()"
                                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                                <form method="POST" action="/usuarios/{{ $u->id }}/anonimizar">
                                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-orange-500 hover:bg-orange-600 rounded-lg">Anonimizar</button>
                                </form>
                            </div>
                        </div>
                    </dialog>
                    @endif

                    {{-- Delete Modal --}}
                    <dialog id="modal-del-user-{{ $u->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $u->name }} ({{ $u->email }})</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/usuarios/{{ $u->id }}/delete">
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>

                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum usuário.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

{{-- Create Modal --}}
<dialog id="modal-create-user" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Novo Usuário</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="/usuarios/store" class="space-y-3">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                <input type="text" name="name" required placeholder="Nome completo"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">E-mail *</label>
                <input type="email" name="email" required placeholder="usuario@exemplo.com"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                <input type="text" name="cpf" placeholder="000.000.000-00" maxlength="14"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 cpf-mask">
                <p class="text-[10px] text-slate-400 mt-0.5">Médico com CPF é vinculado automaticamente ao profissional correspondente.</p>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Papel *</label>
                <select name="role" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="paciente">Paciente</option>
                    <option value="medico">Médico</option>
                    <option value="gestor">Gestor</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Vínculo com Profissional (se Médico)</label>
                <select name="profissional_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Nenhum —</option>
                    @foreach($profissionaisLista as $pr)
                    <option value="{{ $pr->id }}">{{ $pr->nome }} ({{ $pr->especialidade }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Vínculo com Paciente (se Paciente)</label>
                <select name="paciente_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Nenhum —</option>
                    @foreach($pacientesLista as $pac)
                    <option value="{{ $pac->id }}">{{ $pac->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Senha *</label>
                <input type="password" name="password" required placeholder="••••••••"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                <p class="text-xs text-slate-400 mt-1">Padrão sugerido: itapecare123</p>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Criar</button>
            </div>
        </form>
    </div>
</dialog>

<script>
function mascaraCpf(v) {
    return v.replace(/\D/g, '')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d{1,2})$/, '$1-$2')
            .substring(0, 14);
}
document.querySelectorAll('.cpf-mask').forEach(function(el) {
    el.addEventListener('input', function() { this.value = mascaraCpf(this.value); });
});
</script>

@endsection
