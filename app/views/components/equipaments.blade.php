@extends('layouts.app')

@section('content')
<div class="h-full flex flex-col p-8 gap-6">

    {{-- 🔹 Header --}}
    <div>
        <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">
            Indicadores de Equipamentos
        </h1>
        <p class="text-sm text-slate-400 mt-1">
            Itapetininga · SP · DATASUS
        </p>
    </div>

    {{-- 🔹 Filtros --}}
    <div class="flex gap-2 flex-wrap">
        <select class="px-3 py-2 text-sm border rounded-lg">
            <option>Diagnóstico por Imagem</option>
        </select>

        <select class="px-3 py-2 text-sm border rounded-lg">
            <option>Ultrassom Doppler</option>
        </select>

        <button class="px-4 py-2 text-sm bg-[#1594df] text-white rounded-lg">
            Aplicar
        </button>
    </div>

    {{-- 🔹 Cards resumo --}}
    <section class="grid grid-cols-1 sm:grid-cols-4 gap-4">

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Total Equipamentos</p>
            <p class="text-2xl font-bold text-[#1594df] mt-1">11</p>
            {{-- {{ $total_existentes }} --}}
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Em Uso</p>
            <p class="text-2xl font-bold text-green-600 mt-1">11</p>
            {{-- {{ $total_uso }} --}}
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Disponíveis SUS</p>
            <p class="text-2xl font-bold text-purple-600 mt-1">4</p>
            {{-- {{ $total_sus }} --}}
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Estabelecimentos</p>
            <p class="text-2xl font-bold text-orange-500 mt-1">7</p>
            {{-- {{ $total_estabelecimentos }} --}}
        </div>

    </section>

    {{-- 🔹 Tabela por tipo --}}
    <section class="bg-white rounded-2xl border shadow-sm p-5">

        <h2 class="text-base font-semibold mb-4">
            Equipamentos por Tipo
        </h2>

        <div class="overflow-auto">
            <table class="w-full text-sm text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Equipamento</th>
                        <th class="px-4 py-3">Existentes</th>
                        <th class="px-4 py-3">Em Uso</th>
                        <th class="px-4 py-3">SUS</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    {{-- LOOP REAL --}}
                    {{--
                    @foreach($equipamentos as $e)
                    <tr>
                        <td class="px-4 py-3">{{ $e->nome }}</td>
                        <td class="px-4 py-3">{{ $e->existentes }}</td>
                        <td class="px-4 py-3">{{ $e->uso }}</td>
                        <td class="px-4 py-3">{{ $e->sus }}</td>
                    </tr>
                    @endforeach
                    --}}

                    {{-- MOCK --}}
                    <tr>
                        <td class="px-4 py-3">Ultrassom Doppler Colorido</td>
                        <td class="px-4 py-3">11</td>
                        <td class="px-4 py-3">11</td>
                        <td class="px-4 py-3">4</td>
                    </tr>

                </tbody>
            </table>
        </div>

    </section>

    {{-- 🔹 Tabela por estabelecimento --}}
    <section class="bg-white rounded-2xl border shadow-sm p-5 flex-1 flex flex-col">

        <h2 class="text-base font-semibold mb-4">
            Distribuição por Estabelecimento
        </h2>

        <div class="flex-1 overflow-auto">
            <table class="w-full text-sm text-slate-600">

                <thead class="text-xs uppercase bg-slate-50 text-slate-400 sticky top-0">
                    <tr>
                        <th class="px-4 py-3">CNES</th>
                        <th class="px-4 py-3">Estabelecimento</th>
                        <th class="px-4 py-3">Existentes</th>
                        <th class="px-4 py-3">Em Uso</th>
                        <th class="px-4 py-3">SUS</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    {{-- LOOP REAL --}}
                    {{--
                    @foreach($dados as $d)
                    <tr>
                        <td class="px-4 py-3 font-mono text-[#1594df]">{{ $d->cnes }}</td>
                        <td class="px-4 py-3">{{ $d->nome }}</td>
                        <td class="px-4 py-3">{{ $d->existentes }}</td>
                        <td class="px-4 py-3">{{ $d->uso }}</td>
                        <td class="px-4 py-3">
                            {{ $d->sus == 'S' ? 'Sim' : 'Não' }}
                        </td>
                    </tr>
                    @endforeach
                    --}}

                    {{-- MOCK --}}
                    <tr>
                        <td class="px-4 py-3 font-mono text-[#1594df]">6639658</td>
                        <td class="px-4 py-3">AME Itapetininga</td>
                        <td class="px-4 py-3">3</td>
                        <td class="px-4 py-3">3</td>
                        <td class="px-4 py-3">Sim</td>
                    </tr>

                </tbody>
            </table>
        </div>

    </section>

</div>
@endsection