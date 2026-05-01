@extends('layouts.app')

@section('content')
<div class="h-full flex flex-col p-6 space-y-6">

    {{-- 🔹 Cabeçalho --}}
    <div>
        <h1 class="text-2xl font-bold text-neutral-900">Relatórios</h1>
        <p class="text-sm text-slate-400">Análise de dados da saúde pública</p>
    </div>

    {{-- 🔹 Filtros --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-wrap gap-4 items-end">

        <div>
            <label class="text-xs text-slate-400">Data início</label>
            <input type="date" class="block border rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="text-xs text-slate-400">Data fim</label>
            <input type="date" class="block border rounded-lg px-3 py-2 text-sm">
        </div>

        <div>
            <label class="text-xs text-slate-400">Tipo</label>
            <select class="block border rounded-lg px-3 py-2 text-sm">
                <option>Todos</option>
                <option>Dengue</option>
                <option>COVID</option>
            </select>
        </div>

        <button class="bg-[#1594df] text-white px-4 py-2 rounded-lg text-sm hover:bg-[#38aef2] transition">
            Filtrar
        </button>

    </div>

    {{-- 🔹 Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-sm text-slate-500">Total de Casos</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">+0% vs mês anterior</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-sm text-slate-500">Atendimentos</p>
            <p class="text-3xl font-bold text-green-600 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Total no período</p>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <p class="text-sm text-slate-500">Taxa de Ocupação</p>
            <p class="text-3xl font-bold text-red-500 mt-1">--%</p>
            <p class="text-xs text-slate-400 mt-1">Leitos ocupados</p>
        </div>

    </div>

    {{-- 🔹 Gráficos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 flex-1">

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <h2 class="text-base font-semibold mb-4">Evolução de Casos</h2>
            <div class="h-64 flex items-center justify-center text-slate-400">
                Gráfico aqui
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-100">
            <h2 class="text-base font-semibold mb-4">Casos por Tipo</h2>
            <div class="h-64 flex items-center justify-center text-slate-400">
                Gráfico aqui
            </div>
        </div>

    </div>

    {{-- 🔹 Tabela --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold">Detalhamento</h2>
            <button class="text-sm text-[#1594df] hover:underline">Exportar</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="bg-slate-50 text-xs uppercase text-slate-400">
                    <tr>
                        <th class="px-4 py-3">Data</th>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Quantidade</th>
                        <th class="px-4 py-3">Local</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td class="px-4 py-3">--</td>
                        <td class="px-4 py-3">--</td>
                        <td class="px-4 py-3">--</td>
                        <td class="px-4 py-3">--</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </div>

</div>
@endsection