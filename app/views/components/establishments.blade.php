@section('title', 'Estabelecimentos')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Estabelecimentos de Saúde</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Fonte: CNES/DATASUS</p>
        </div>
        @if(($sessionRole ?? null) === 'gestor')
        <button onclick="document.getElementById('modal-create-estab').showModal()"
            class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">
            + Novo Estabelecimento
        </button>
        @endif
    </div>

    {{-- Busca + filtros --}}
    <form method="GET" action="/establishments" id="form-estab" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Buscar</label>
                <input type="text" name="busca" value="{{ $busca }}"
                    placeholder="Nome do estabelecimento ou CNES..."
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] bg-white"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Gestão</label>
                <select name="gestao" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $gestao === 'Todos' ? 'selected' : '' }}>Todas as gestões</option>
                    <option value="Municipal" {{ $gestao === 'Municipal' ? 'selected' : '' }}>Municipal</option>
                    <option value="Estadual" {{ $gestao === 'Estadual' ? 'selected' : '' }}>Estadual</option>
                    <option value="Federal" {{ $gestao === 'Federal' ? 'selected' : '' }}>Federal</option>
                </select>
            </div>
        </div>
        <div class="flex items-center gap-3 mt-3">
            <button type="submit" class="px-5 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">Buscar</button>
            @if($busca || $gestao !== 'Todos')
            <a href="/establishments" class="text-sm text-slate-500 hover:text-slate-700 transition-colors">Limpar filtros</a>
            @endif
        </div>
    </form>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Lista de Estabelecimentos</h2>
            <span class="text-xs text-slate-400">{{ $total }} resultado(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">CNES</th>
                        <th class="px-4 py-3 font-semibold">Tipo</th>
                        <th class="px-4 py-3 font-semibold">Gestão</th>
                        <th class="px-4 py-3 font-semibold">Bairro</th>
                        <th class="px-4 py-3 font-semibold">Telefone</th>
                        <th class="px-4 py-3 font-semibold">Atualizado</th>
                        @if(($sessionRole ?? null) === 'gestor')
                        <th class="px-4 py-3 font-semibold">Ações</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($estabelecimentos as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800 text-xs">
                            <a href="/establishments/{{ $item->id }}" class="hover:text-[#1594df] hover:underline">{{ $item->nome }}</a>
                        </td>
                        <td class="px-4 py-3 text-[#1594df] font-mono text-xs">{{ $item->cnes }}</td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ $item->tipo_estabelecimento }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $item->gestao === 'MUNICIPAL' ? 'bg-green-50 text-green-700' : ($item->gestao === 'ESTADUAL' ? 'bg-yellow-50 text-yellow-700' : 'bg-blue-50 text-blue-700') }}">
                                {{ ucfirst(strtolower($item->gestao)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $item->bairro }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $item->telefone ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">
                            {{ $item->atualizado_em ? date('d/m/Y', strtotime($item->atualizado_em)) : '—' }}
                        </td>
                        @if(($sessionRole ?? null) === 'gestor')
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <a href="/establishments/{{ $item->id }}" title="Ver estabelecimento"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-[#1594df] hover:bg-sky-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.641 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                </a>
                                <button onclick="document.getElementById('modal-edit-estab-{{ $item->id }}').showModal()" title="Editar estabelecimento"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                <button onclick="document.getElementById('modal-del-estab-{{ $item->id }}').showModal()" title="Excluir estabelecimento"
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
                    {{-- Edit dialog --}}
                    <dialog id="modal-edit-estab-{{ $item->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
                        <div class="p-6">
                            <h3 class="text-base font-semibold text-neutral-800 mb-4">Editar Estabelecimento</h3>
                            <form method="POST" action="/establishments/{{ $item->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                                        <input type="text" name="nome" value="{{ $item->nome }}" required
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CNES</label>
                                        <input type="text" name="cnes" value="{{ $item->cnes }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CNPJ</label>
                                        <input type="text" name="cnpj" value="{{ $item->cnpj }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Razão Social</label>
                                        <input type="text" name="nome_empresarial" value="{{ $item->nome_empresarial }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
                                        <input type="text" name="tipo_estabelecimento" value="{{ $item->tipo_estabelecimento }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Gestão</label>
                                        <select name="gestao" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach(['MUNICIPAL','ESTADUAL','FEDERAL'] as $g)
                                            <option value="{{ $g }}" {{ strtoupper($item->gestao) === $g ? 'selected' : '' }}>{{ ucfirst(strtolower($g)) }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Logradouro</label>
                                        <input type="text" name="logradouro" value="{{ $item->logradouro }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                                        <input type="text" name="numero" value="{{ $item->numero }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                                        <input type="text" name="bairro" value="{{ $item->bairro }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                                        <input type="text" name="cep" value="{{ $item->cep }}" placeholder="00000-000"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                                        <input type="text" name="telefone" value="{{ $item->telefone }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Horário de Funcionamento</label>
                                        <textarea name="horario_funcionamento" rows="2" placeholder="Ex: Segunda a Sexta: 07h às 19h"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 resize-none">{{ $item->horario_funcionamento }}</textarea>
                                    </div>
                                </div>

                                {{-- Especialidades oferecidas --}}
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-2">Especialidades oferecidas</label>
                                    <div class="grid grid-cols-2 gap-1.5 max-h-44 overflow-y-auto pr-1 border border-slate-100 rounded-lg p-2">
                                        @foreach($especialidadesLista as $esp)
                                        @php
                                            $checked  = in_array($esp->id, $estabEspIds[$item->id] ?? []);
                                            $medCount = $profCountMap[$item->id][$esp->nome] ?? 0;
                                        @endphp
                                        <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-slate-50 cursor-pointer transition-colors">
                                            <input type="checkbox" name="especialidades[]" value="{{ $esp->id }}"
                                                {{ $checked ? 'checked' : '' }}
                                                class="h-3.5 w-3.5 rounded border-slate-300 accent-[#1594df]">
                                            <span class="flex-1 text-xs text-slate-700">{{ $esp->nome }}</span>
                                            @if($medCount > 0)
                                            <span class="text-[10px] font-bold text-[#1594df]">{{ $medCount }} méd.</span>
                                            @endif
                                        </label>
                                        @endforeach
                                    </div>
                                    <p class="text-[10px] text-slate-400 mt-1">O número indica médicos ativos nessa especialidade nesta unidade.</p>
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

                    {{-- Delete dialog --}}
                    <dialog id="modal-del-estab-{{ $item->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $item->nome }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/establishments/{{ $item->id }}/delete">
            {!! csrf_field() !!}
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>
                    @endif

                    @empty
                    <tr>
                        <td colspan="{{ ($sessionRole ?? null) === 'gestor' ? 8 : 7 }}" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum estabelecimento encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

@if(($sessionRole ?? null) === 'gestor')
{{-- Create dialog --}}
<dialog id="modal-create-estab" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-4">Novo Estabelecimento</h3>
        <form method="POST" action="/establishments/store" class="space-y-3">
            {!! csrf_field() !!}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                    <input type="text" name="nome" required placeholder="Nome do estabelecimento"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CNES</label>
                    <input type="text" name="cnes" placeholder="0000000"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CNPJ</label>
                    <input type="text" name="cnpj"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Razão Social</label>
                    <input type="text" name="nome_empresarial"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
                    <input type="text" name="tipo_estabelecimento" placeholder="Ex: CENTRO DE SAUDE/UBS"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Gestão</label>
                    <select name="gestao" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="MUNICIPAL">Municipal</option>
                        <option value="ESTADUAL">Estadual</option>
                        <option value="FEDERAL">Federal</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Logradouro</label>
                    <input type="text" name="logradouro"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                    <input type="text" name="numero"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                    <input type="text" name="bairro"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                    <input type="text" name="cep" placeholder="00000-000"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                    <input type="text" name="telefone"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Horário de Funcionamento</label>
                    <textarea name="horario_funcionamento" rows="2" placeholder="Ex: Segunda a Sexta: 07h às 19h"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 resize-none"></textarea>
                </div>
            </div>

            {{-- Especialidades oferecidas --}}
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-2">Especialidades oferecidas</label>
                <div class="grid grid-cols-2 gap-1.5 max-h-44 overflow-y-auto pr-1 border border-slate-100 rounded-lg p-2">
                    @foreach($especialidadesLista as $esp)
                    <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-slate-50 cursor-pointer transition-colors">
                        <input type="checkbox" name="especialidades[]" value="{{ $esp->id }}"
                            class="h-3.5 w-3.5 rounded border-slate-300 accent-[#1594df]">
                        <span class="text-xs text-slate-700">{{ $esp->nome }}</span>
                    </label>
                    @endforeach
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
