@section('title', 'Leitos')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Leitos</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Disponibilidade e ocupação hospitalar</p>
        </div>
        @if(($sessionRole ?? null) === 'gestor')
        <button onclick="document.getElementById('modal-create-leito').showModal()"
            class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">
            + Novo Leito
        </button>
        @endif
    </div>

    {{-- Cards resumo --}}
    <section class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Total de Leitos</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">{{ $leitosTotal }}</p>
            <p class="text-xs text-slate-400 mt-1">No município</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Ocupados</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $leitosOcupados }}</p>
            <p class="text-xs text-slate-400 mt-1">Em uso agora</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-green-500">
            <p class="text-sm text-slate-500">Disponíveis</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $leitosDisp }}</p>
            <p class="text-xs text-slate-400 mt-1">Livres</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-orange-400">
            <p class="text-sm text-slate-500">Taxa de Ocupação</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ $taxaOcupacao }}%</p>
            <p class="text-xs text-slate-400 mt-1">Média geral</p>
        </div>
    </section>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Distribuição por Unidade e Tipo</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Estabelecimento</th>
                        <th class="px-4 py-3 font-semibold">Tipo de Leito</th>
                        <th class="px-4 py-3 font-semibold text-center">Total</th>
                        <th class="px-4 py-3 font-semibold text-center">Ocupados</th>
                        <th class="px-4 py-3 font-semibold text-center">Disponíveis</th>
                        <th class="px-4 py-3 font-semibold text-center">SUS</th>
                        <th class="px-4 py-3 font-semibold">Ocupação</th>
                        @if(($sessionRole ?? null) === 'gestor')
                        <th class="px-4 py-3 font-semibold">Ações</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($leitos as $l)
                    @php
                        $disp = $l->total - $l->ocupados;
                        $pct = $l->total > 0 ? round($l->ocupados / $l->total * 100) : 0;
                        $barColor = $pct >= 90 ? 'bg-red-500' : ($pct >= 70 ? 'bg-orange-400' : 'bg-green-500');
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800 text-xs">{{ $l->estabelecimento ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $l->tipo }}</td>
                        <td class="px-4 py-3 text-center font-mono">{{ $l->total }}</td>
                        <td class="px-4 py-3 text-center text-red-500 font-mono">{{ $l->ocupados }}</td>
                        <td class="px-4 py-3 text-center text-green-600 font-mono">{{ $disp }}</td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $l->sus ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $l->sus ? 'Sim' : 'Não' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 w-32">
                            <div class="flex items-center gap-2">
                                <div class="flex-1 bg-slate-100 rounded-full h-2">
                                    <div class="h-2 rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs text-slate-500 w-8">{{ $pct }}%</span>
                            </div>
                        </td>
                        @if(($sessionRole ?? null) === 'gestor')
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <button onclick="document.getElementById('modal-edit-leito-{{ $l->id }}').showModal()" title="Editar leito"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                <button onclick="document.getElementById('modal-del-leito-{{ $l->id }}').showModal()" title="Excluir leito"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                        @endif
                    </tr>

                    @if(($sessionRole ?? null) === 'gestor')
                    <dialog id="modal-edit-leito-{{ $l->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <h3 class="text-base font-semibold text-neutral-800 mb-4">Editar Leito</h3>
                            <form method="POST" action="/leitos/{{ $l->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Estabelecimento</label>
                                    <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        @foreach($estabelecimentos as $e)
                                        <option value="{{ $e->id }}" {{ $l->estabelecimento_id == $e->id ? 'selected' : '' }}>{{ $e->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
                                        <input type="text" name="tipo" value="{{ $l->tipo }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Total</label>
                                        <input type="number" name="total" value="{{ $l->total }}" min="0"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Ocupados</label>
                                        <input type="number" name="ocupados" value="{{ $l->ocupados }}" min="0"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div class="flex items-center gap-2 pt-5">
                                        <input type="checkbox" name="sus" id="sus-edit-{{ $l->id }}" {{ $l->sus ? 'checked' : '' }}
                                            class="rounded border-slate-300">
                                        <label for="sus-edit-{{ $l->id }}" class="text-xs text-slate-600">Leito SUS</label>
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

                    <dialog id="modal-del-leito-{{ $l->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $l->tipo }} · {{ $l->estabelecimento ?? '—' }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/leitos/{{ $l->id }}/delete">
            {!! csrf_field() !!}
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>
                    @endif

                    @empty
                    <tr><td colspan="{{ ($sessionRole ?? null) === 'gestor' ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum dado de leitos disponível.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-create-leito" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-4">Novo Leito</h3>
        <form method="POST" action="/leitos/store" class="space-y-3">
            {!! csrf_field() !!}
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
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipo *</label>
                    <input type="text" name="tipo" required placeholder="Ex: UTI, Clínico"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Total</label>
                    <input type="number" name="total" value="0" min="0"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Ocupados</label>
                    <input type="number" name="ocupados" value="0" min="0"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="flex items-center gap-2 pt-5">
                    <input type="checkbox" name="sus" id="sus-create" class="rounded border-slate-300">
                    <label for="sus-create" class="text-xs text-slate-600">Leito SUS</label>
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

@endsection
