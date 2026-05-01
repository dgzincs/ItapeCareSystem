@extends('layouts.app')

@section('content')
<div class="h-full flex flex-col p-6 space-y-6">

    {{-- Header --}}
    <div>
        <h1 class="text-2xl font-bold text-neutral-900">Indicadores</h1>
        <p class="text-sm text-slate-400">Visão estratégica da saúde</p>
    </div>

    {{-- KPIs --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Incidência Dengue</p>
            <p class="text-3xl font-bold text-red-500 mt-1">--</p>
            <p class="text-xs text-slate-400">por 1000 hab.</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Taxa de Ocupação</p>
            <p class="text-3xl font-bold text-blue-500 mt-1">--%</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Atendimentos/dia</p>
            <p class="text-3xl font-bold text-green-500 mt-1">--</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <p class="text-sm text-slate-500">Pacientes/Profissional</p>
            <p class="text-3xl font-bold text-purple-500 mt-1">--</p>
        </div>

    </div>

    {{-- Gráficos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 flex-1">

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <h2 class="font-semibold mb-4">Tendência de Casos</h2>
            <div class="h-64 flex items-center justify-center text-slate-400">
                Gráfico aqui
            </div>
        </div>

        <div class="bg-white p-5 rounded-2xl border shadow-sm">
            <h2 class="font-semibold mb-4">Comparação por Unidade</h2>
            <div class="h-64 flex items-center justify-center text-slate-400">
                Gráfico aqui
            </div>
        </div>

    </div>

    {{-- Ranking --}}
    <div class="bg-white p-5 rounded-2xl border shadow-sm">
        <h2 class="font-semibold mb-4">Regiões Críticas</h2>

        <table class="w-full text-sm text-slate-600">
            <thead class="text-xs text-slate-400 uppercase">
                <tr>
                    <th class="text-left py-2">Região</th>
                    <th class="text-left py-2">Casos</th>
                    <th class="text-left py-2">Risco</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>Bairro X</td>
                    <td>--</td>
                    <td class="text-red-500 font-medium">Alto</td>
                </tr>
            </tbody>
        </table>
    </div>

</div>
@endsection