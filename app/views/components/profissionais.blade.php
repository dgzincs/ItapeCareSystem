@section('title', 'Profissionais')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Profissionais de Saúde</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Equipe cadastrada nas unidades</p>
        </div>
        @if(($sessionRole ?? null) === 'gestor')
        <button onclick="document.getElementById('modal-create-prof').showModal()"
            class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">
            + Novo Profissional
        </button>
        @endif
    </div>

    {{-- Filtros --}}
    <form method="GET" action="/profissionais" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Especialidade</label>
                <select name="especialidade" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $especialidade === 'Todos' ? 'selected' : '' }}>Todas as especialidades</option>
                    @foreach($especialidades as $e)
                    <option value="{{ $e->nome }}" {{ $especialidade === $e->nome ? 'selected' : '' }}>{{ $e->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Estabelecimento</label>
                <select name="estabelecimento" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $estab === 'Todos' ? 'selected' : '' }}>Todos os estabelecimentos</option>
                    @foreach($estabelecimentos as $e)
                    <option value="{{ $e->id }}" {{ $estab == $e->id ? 'selected' : '' }}>{{ $e->nome }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </form>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Lista de Profissionais</h2>
            <span class="text-xs text-slate-400">{{ count($profissionais) }} profissional(is)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">CNS</th>
                        <th class="px-4 py-3 font-semibold">Especialidade</th>
                        <th class="px-4 py-3 font-semibold">CBO</th>
                        <th class="px-4 py-3 font-semibold">Estabelecimento</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        <th class="px-4 py-3 font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($profissionais as $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">
                            <a href="/profissionais/{{ $p->id }}" class="hover:text-[#1594df] hover:underline">{{ $p->nome }}</a>
                        </td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">{{ $p->cns ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->especialidade }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-400">{{ $p->cbo ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $p->estabelecimento ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $p->ativo ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $p->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <a href="/profissionais/{{ $p->id }}" title="Ver profissional"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-[#1594df] hover:bg-sky-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.641 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                </a>
                                @if(($sessionRole ?? null) === 'gestor')
                                <button onclick="document.getElementById('modal-edit-prof-{{ $p->id }}').showModal()" title="Editar profissional"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                <button onclick="document.getElementById('modal-del-prof-{{ $p->id }}').showModal()" title="Excluir profissional"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    @if(($sessionRole ?? null) === 'gestor')
                    <dialog id="modal-edit-prof-{{ $p->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <h3 class="text-base font-semibold text-neutral-800 mb-4">Editar Profissional</h3>
                            <form method="POST" action="/profissionais/{{ $p->id }}/update" class="space-y-3">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                                        <input type="text" name="nome" value="{{ $p->nome }}" required
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                                        <input type="text" name="cpf" value="{{ $p->cpf ? preg_replace('/(\d{3})(\d{3})(\d{3})(\d{2})/', '$1.$2.$3-$4', $p->cpf) : '' }}"
                                            placeholder="000.000.000-00" maxlength="14"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 cpf-mask">
                                        @if($p->cpf)
                                        @php $userVinculado = null; /* verificado no controller */ @endphp
                                        <p class="text-[10px] text-slate-400 mt-0.5">Salvar com CPF vincula automaticamente ao usuário médico com o mesmo CPF.</p>
                                        @else
                                        <p class="text-[10px] text-slate-400 mt-0.5">Informe o CPF para vincular automaticamente ao usuário médico.</p>
                                        @endif
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Estabelecimento</label>
                                    <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        @foreach($estabelecimentos as $e)
                                        <option value="{{ $e->id }}" {{ $p->estabelecimento_id == $e->id ? 'selected' : '' }}>{{ $e->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CNS</label>
                                        <input type="text" name="cns" value="{{ $p->cns }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CBO</label>
                                        <input type="text" name="cbo" value="{{ $p->cbo }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Especialidade *</label>
                                        <select name="especialidade" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            <option value="">— Selecione —</option>
                                            @foreach($especialidadesLista as $esp)
                                            <option value="{{ $esp->nome }}" {{ $p->especialidade === $esp->nome ? 'selected' : '' }}>{{ $esp->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <input type="checkbox" name="ativo" id="ativo-edit-{{ $p->id }}" {{ $p->ativo ? 'checked' : '' }}
                                            class="rounded border-slate-300">
                                        <label for="ativo-edit-{{ $p->id }}" class="text-xs text-slate-600">Ativo</label>
                                    </div>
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

                    <dialog id="modal-del-prof-{{ $p->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $p->nome }} · {{ $p->especialidade }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/profissionais/{{ $p->id }}/delete">
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>
                    @endif

                    @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum profissional encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('components.pagination', ['page' => $page, 'totalPages' => $totalPages, 'total' => $total])
    </section>

</div>

@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-create-prof" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-4">Novo Profissional</h3>
        <form method="POST" action="/profissionais/store" class="space-y-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                    <input type="text" name="nome" required placeholder="Nome completo"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                    <input type="text" name="cpf" placeholder="000.000.000-00" maxlength="14"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 cpf-mask">
                    <p class="text-[10px] text-slate-400 mt-0.5">Se houver um usuário médico com o mesmo CPF, o vínculo será feito automaticamente.</p>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Estabelecimento</label>
                <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    @foreach($estabelecimentos as $e)
                    <option value="{{ $e->id }}">{{ $e->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CNS</label>
                    <input type="text" name="cns"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CBO</label>
                    <input type="text" name="cbo"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Especialidade *</label>
                    <select name="especialidade" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">— Selecione —</option>
                        @foreach($especialidadesLista as $esp)
                        <option value="{{ $esp->nome }}">{{ $esp->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="ativo" id="ativo-create" checked class="rounded border-slate-300">
                    <label for="ativo-create" class="text-xs text-slate-600">Ativo</label>
                </div>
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
@endif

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
