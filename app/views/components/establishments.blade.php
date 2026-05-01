@extends('layouts.app')

@section('content')
<div class="h-full flex flex-col p-8 gap-6">

    {{-- 🔹 Header --}}
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">
                Estabelecimentos de Saúde
            </h1>
            <p class="text-sm text-slate-400 mt-1">
                Itapetininga · CNES / DATASUS
            </p>
        </div>

        <div class="flex gap-2">
            <input type="text"
                   placeholder="Buscar por nome ou CNES..."
                   class="px-3 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#1594df]">

            <button class="px-4 py-2 text-sm bg-[#1594df] text-white rounded-lg hover:bg-[#38aef2] transition">
                Buscar
            </button>
        </div>
    </div>

    {{-- 🔹 Filtros --}}
    <div class="flex gap-2 flex-wrap">
        <button class="text-xs px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200">
            Todos
        </button>
        <button class="text-xs px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200">
            Municipal
        </button>
        <button class="text-xs px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200">
            Estadual
        </button>
        <button class="text-xs px-3 py-1.5 rounded-full bg-slate-100 hover:bg-slate-200">
            Particular
        </button>
    </div>

    {{-- 🔹 Tabela --}}
    <div class="flex-1 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden flex flex-col">

        {{-- Cabeçalho --}}
        <div class="px-6 py-4 border-b text-sm font-semibold text-slate-600">
            Lista de Estabelecimentos
        </div>

        {{-- Conteúdo scrollável --}}
        <div class="flex-1 overflow-auto">
            <table class="w-full text-sm text-left text-slate-600">
                
                <thead class="text-xs uppercase bg-slate-50 text-slate-400 sticky top-0">
                    <tr>
                        <th class="px-4 py-3">Nome</th>
                        <th class="px-4 py-3">CNES</th>
                        <th class="px-4 py-3">CNPJ</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Gestão</th>
                        <th class="px-4 py-3">Cidade</th>
                        <th class="px-4 py-3 text-right">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    {{-- 🔸 LOOP REAL (comentado) --}}
                    {{--
                    @foreach($estabelecimentos as $item)
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-4 py-3 font-medium text-neutral-800">
                            {{ $item->nome }}
                        </td>

                        <td class="px-4 py-3 font-mono text-[#1594df]">
                            {{ $item->cnes }}
                        </td>

                        <td class="px-4 py-3 font-mono text-slate-500">
                            {{ $item->cnpj }}
                        </td>

                        <td class="px-4 py-3">
                            {{ $item->tipo_unidade }}
                        </td>

                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $item->gestao === 'M' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                {{ $item->gestao === 'M' ? 'Municipal' : 'Estadual' }}
                            </span>
                        </td>

                        <td class="px-4 py-3">
                            {{ $item->municipio }}
                        </td>

                        <td class="px-4 py-3 text-right">
                            <a href="/estabelecimentos/{{ $item->id }}"
                               class="text-[#1594df] hover:underline text-xs font-medium">
                                Ver ficha
                            </a>
                        </td>
                    </tr>
                    @endforeach
                    --}}

                    {{-- 🔸 MOCK (pra não quebrar) --}}
                    <tr>
                        <td class="px-4 py-3 font-medium text-neutral-800">
                            Clínica Exemplo
                        </td>
                        <td class="px-4 py-3 font-mono text-[#1594df]">
                            1234567
                        </td>
                        <td class="px-4 py-3 font-mono text-slate-500">
                            00.000.000/0000-00
                        </td>
                        <td class="px-4 py-3">
                            Consultório
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-green-50 text-green-700">
                                Municipal
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            Itapetininga
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="#" class="text-[#1594df] text-xs font-medium hover:underline">
                                Ver ficha
                            </a>
                        </td>
                    </tr>

                </tbody>
            </table>
        </div>

        {{-- 🔹 Footer / paginação --}}
        <div class="px-6 py-3 border-t text-xs text-slate-400 flex justify-between">
            <span>Mostrando 1 resultado</span>
            <span>Página 1 de 1</span>
        </div>

    </div>

</div>
@endsection