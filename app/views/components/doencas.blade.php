@section('title', 'Doenças Notificáveis')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Doenças Notificáveis</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Vigilância epidemiológica</p>
        </div>
        @if(($sessionRole ?? null) === 'gestor')
        <button onclick="document.getElementById('modal-create-doenca').showModal()"
            class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">
            + Nova Doença
        </button>
        @endif
    </div>

    {{-- Cards resumo --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Casos Ativos</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $totalAtivos }}</p>
            <p class="text-xs text-slate-400 mt-1">Total no município</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-orange-400">
            <p class="text-sm text-slate-500">Notificações</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ $totalNotif }}</p>
            <p class="text-xs text-slate-400 mt-1">Registradas no período</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-600">
            <p class="text-sm text-slate-500">Doenças em Alto Risco</p>
            <p class="text-3xl font-bold text-red-700 mt-1">{{ $altaRisco }}</p>
            <p class="text-xs text-slate-400 mt-1">Requerem atenção imediata</p>
        </div>
    </section>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Painel de Doenças</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Doença</th>
                        <th class="px-4 py-3 font-semibold">CID</th>
                        <th class="px-4 py-3 font-semibold text-center">Casos Ativos</th>
                        <th class="px-4 py-3 font-semibold text-center">Notificações</th>
                        <th class="px-4 py-3 font-semibold">Risco</th>
                        @if(($sessionRole ?? null) === 'gestor')
                        <th class="px-4 py-3 font-semibold">Ações</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($doencas as $d)
                    @php
                        $riscoBadge = match($d->risco) {
                            'Alto'  => 'bg-red-50 text-red-700',
                            'Médio' => 'bg-yellow-50 text-yellow-700',
                            default => 'bg-green-50 text-green-700',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $d->nome }}</td>
                        <td class="px-4 py-3 font-mono text-xs text-slate-400">{{ $d->cid ?? '—' }}</td>
                        <td class="px-4 py-3 text-center font-bold {{ $d->casos_ativos > 50 ? 'text-red-500' : 'text-slate-700' }}">
                            {{ $d->casos_ativos }}
                        </td>
                        <td class="px-4 py-3 text-center text-slate-600">{{ $d->notificacoes }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $riscoBadge }}">{{ $d->risco }}</span>
                        </td>
                        @if(($sessionRole ?? null) === 'gestor')
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <button onclick="document.getElementById('modal-edit-doenca-{{ $d->id }}').showModal()" title="Editar doença"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                <button onclick="document.getElementById('modal-del-doenca-{{ $d->id }}').showModal()" title="Excluir doença"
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
                    <dialog id="modal-edit-doenca-{{ $d->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <h3 class="text-base font-semibold text-neutral-800 mb-4">Editar Doença</h3>
                            <form method="POST" action="/doencas/{{ $d->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                                    <input type="text" name="nome" value="{{ $d->nome }}" required
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CID</label>
                                        <select name="cid" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            <option value="">— Selecione —</option>
                                            <optgroup label="A90–A99 · Arboviroses">
                                                <option value="A90" {{ $d->cid === 'A90' ? 'selected' : '' }}>A90 – Dengue</option>
                                                <option value="A91" {{ $d->cid === 'A91' ? 'selected' : '' }}>A91 – Dengue Hemorrágica</option>
                                                <option value="A92.0" {{ $d->cid === 'A92.0' ? 'selected' : '' }}>A92.0 – Chikungunya</option>
                                                <option value="A92.5" {{ $d->cid === 'A92.5' ? 'selected' : '' }}>A92.5 – Vírus Zika</option>
                                                <option value="A95" {{ $d->cid === 'A95' ? 'selected' : '' }}>A95 – Febre Amarela</option>
                                                <option value="A98.8" {{ $d->cid === 'A98.8' ? 'selected' : '' }}>A98.8 – Outras febres hemorrágicas</option>
                                            </optgroup>
                                            <optgroup label="J09–J18 · Resp. viral">
                                                <option value="J09" {{ $d->cid === 'J09' ? 'selected' : '' }}>J09 – Influenza identificada</option>
                                                <option value="J10" {{ $d->cid === 'J10' ? 'selected' : '' }}>J10 – Influenza sazonal</option>
                                                <option value="J11" {{ $d->cid === 'J11' ? 'selected' : '' }}>J11 – Influenza não identificada</option>
                                                <option value="J12" {{ $d->cid === 'J12' ? 'selected' : '' }}>J12 – Pneumonia viral</option>
                                                <option value="J18" {{ $d->cid === 'J18' ? 'selected' : '' }}>J18 – Pneumonia</option>
                                            </optgroup>
                                            <optgroup label="A15–A19 · Tuberculose">
                                                <option value="A15" {{ $d->cid === 'A15' ? 'selected' : '' }}>A15 – TB pulmonar confirmada</option>
                                                <option value="A16" {{ $d->cid === 'A16' ? 'selected' : '' }}>A16 – TB pulmonar</option>
                                                <option value="A18" {{ $d->cid === 'A18' ? 'selected' : '' }}>A18 – TB de outros órgãos</option>
                                            </optgroup>
                                            <optgroup label="U07 · COVID-19">
                                                <option value="U07.1" {{ $d->cid === 'U07.1' ? 'selected' : '' }}>U07.1 – COVID-19 confirmado</option>
                                                <option value="U07.2" {{ $d->cid === 'U07.2' ? 'selected' : '' }}>U07.2 – COVID-19 suspeito</option>
                                            </optgroup>
                                            <optgroup label="B15–B19 · Hepatites">
                                                <option value="B15" {{ $d->cid === 'B15' ? 'selected' : '' }}>B15 – Hepatite A</option>
                                                <option value="B16" {{ $d->cid === 'B16' ? 'selected' : '' }}>B16 – Hepatite B</option>
                                                <option value="B17" {{ $d->cid === 'B17' ? 'selected' : '' }}>B17 – Hepatite C</option>
                                            </optgroup>
                                            <optgroup label="A00–A09 · Intestinais">
                                                <option value="A00" {{ $d->cid === 'A00' ? 'selected' : '' }}>A00 – Cólera</option>
                                                <option value="A01" {{ $d->cid === 'A01' ? 'selected' : '' }}>A01 – Febre tifoide</option>
                                                <option value="A09" {{ $d->cid === 'A09' ? 'selected' : '' }}>A09 – Gastroenterite</option>
                                            </optgroup>
                                            <optgroup label="B50–B64 · Protozooses">
                                                <option value="B50" {{ $d->cid === 'B50' ? 'selected' : '' }}>B50 – Malária P. falciparum</option>
                                                <option value="B55" {{ $d->cid === 'B55' ? 'selected' : '' }}>B55 – Leishmaniose</option>
                                                <option value="B57" {{ $d->cid === 'B57' ? 'selected' : '' }}>B57 – Doença de Chagas</option>
                                            </optgroup>
                                            <optgroup label="A27 · Leptospirose">
                                                <option value="A27" {{ $d->cid === 'A27' ? 'selected' : '' }}>A27 – Leptospirose</option>
                                            </optgroup>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Risco</label>
                                        <select name="risco" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach(['Baixo','Médio','Alto'] as $r)
                                            <option value="{{ $r }}" {{ $d->risco === $r ? 'selected' : '' }}>{{ $r }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Casos Ativos</label>
                                        <input type="number" name="casos_ativos" value="{{ $d->casos_ativos }}" min="0"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Notificações</label>
                                        <input type="number" name="notificacoes" value="{{ $d->notificacoes }}" min="0"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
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

                    <dialog id="modal-del-doenca-{{ $d->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $d->nome }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/doencas/{{ $d->id }}/delete">
            {!! csrf_field() !!}
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>
                    @endif

                    @empty
                    <tr><td colspan="{{ ($sessionRole ?? null) === 'gestor' ? 6 : 5 }}" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhuma doença registrada.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-create-doenca" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-4">Nova Doença Notificável</h3>
        <form method="POST" action="/doencas/store" class="space-y-3">
            {!! csrf_field() !!}
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                <input type="text" name="nome" required placeholder="Ex: Dengue"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CID</label>
                    <select name="cid" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">— Selecione —</option>
                        <optgroup label="A90–A99 · Arboviroses">
                            <option value="A90">A90 – Dengue</option>
                            <option value="A91">A91 – Dengue Hemorrágica</option>
                            <option value="A92.0">A92.0 – Chikungunya</option>
                            <option value="A92.5">A92.5 – Vírus Zika</option>
                            <option value="A95">A95 – Febre Amarela</option>
                            <option value="A98.8">A98.8 – Outras febres hemorrágicas</option>
                        </optgroup>
                        <optgroup label="J09–J18 · Resp. viral">
                            <option value="J09">J09 – Influenza identificada</option>
                            <option value="J10">J10 – Influenza sazonal</option>
                            <option value="J11">J11 – Influenza não identificada</option>
                            <option value="J12">J12 – Pneumonia viral</option>
                            <option value="J18">J18 – Pneumonia</option>
                        </optgroup>
                        <optgroup label="A15–A19 · Tuberculose">
                            <option value="A15">A15 – TB pulmonar confirmada</option>
                            <option value="A16">A16 – TB pulmonar</option>
                            <option value="A18">A18 – TB de outros órgãos</option>
                        </optgroup>
                        <optgroup label="U07 · COVID-19">
                            <option value="U07.1">U07.1 – COVID-19 confirmado</option>
                            <option value="U07.2">U07.2 – COVID-19 suspeito</option>
                        </optgroup>
                        <optgroup label="B15–B19 · Hepatites">
                            <option value="B15">B15 – Hepatite A</option>
                            <option value="B16">B16 – Hepatite B</option>
                            <option value="B17">B17 – Hepatite C</option>
                        </optgroup>
                        <optgroup label="A00–A09 · Intestinais">
                            <option value="A00">A00 – Cólera</option>
                            <option value="A01">A01 – Febre tifoide</option>
                            <option value="A09">A09 – Gastroenterite</option>
                        </optgroup>
                        <optgroup label="B50–B64 · Protozooses">
                            <option value="B50">B50 – Malária P. falciparum</option>
                            <option value="B55">B55 – Leishmaniose</option>
                            <option value="B57">B57 – Doença de Chagas</option>
                        </optgroup>
                        <optgroup label="A27 · Leptospirose">
                            <option value="A27">A27 – Leptospirose</option>
                        </optgroup>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Risco</label>
                    <select name="risco" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="Baixo">Baixo</option>
                        <option value="Médio">Médio</option>
                        <option value="Alto">Alto</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Casos Ativos</label>
                    <input type="number" name="casos_ativos" value="0" min="0"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Notificações</label>
                    <input type="number" name="notificacoes" value="0" min="0"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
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
