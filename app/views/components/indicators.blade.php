@section('title', 'Indicadores SUS')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div>
        <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Indicadores SUS</h1>
        <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Monitoramento de desempenho da saúde pública</p>
    </div>

    {{-- KPIs --}}
    <section class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Incidência Dengue</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $incidenciaDengue }}</p>
            <p class="text-xs text-slate-400 mt-1">por 1.000 hab.</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-orange-400">
            <p class="text-sm text-slate-500">Taxa de Ocupação</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ $taxaOcupacao }}%</p>
            <p class="text-xs text-slate-400 mt-1">Leitos hospitalares</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Atendimentos Hoje</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">{{ $atendDia }}</p>
            <p class="text-xs text-slate-400 mt-1">Todas as unidades</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-purple-400">
            <p class="text-sm text-slate-500">Pacientes/Profissional</p>
            <p class="text-3xl font-bold text-purple-600 mt-1">{{ $pacPorProf }}</p>
            <p class="text-xs text-slate-400 mt-1">Média por profissional</p>
        </div>
    </section>

    {{-- Gráficos --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Tendência de Consultas (7 dias)</h2>
            <div class="h-56"><canvas id="chart-tendencia"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Atendimentos por Unidade</h2>
            <div class="h-56"><canvas id="chart-unidade"></canvas></div>
        </div>
    </section>

    {{-- Tabela regiões críticas --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Bairros com Maior Demanda</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">#</th>
                        <th class="px-4 py-3 font-semibold">Bairro</th>
                        <th class="px-4 py-3 font-semibold text-center">Consultas</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($regioes as $i => $r)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 text-slate-400 text-xs">{{ $i + 1 }}</td>
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $r->regiao }}</td>
                        <td class="px-4 py-3 text-center font-bold text-[#1594df]">{{ $r->casos }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="px-4 py-8 text-center text-slate-400 text-sm">Sem dados disponíveis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    new Chart(document.getElementById('chart-tendencia'), {
        type: 'line',
        data: {
            labels: {!! $tendLabels !!},
            datasets: [{ label: 'Consultas', data: {!! $tendData !!}, borderColor: '#1594df', backgroundColor: 'rgba(21,148,223,0.1)', tension: 0.4, fill: true, pointRadius: 4 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
    });

    new Chart(document.getElementById('chart-unidade'), {
        type: 'bar',
        data: {
            labels: {!! $unidLabels !!},
            datasets: [{ label: 'Consultas', data: {!! $unidData !!}, backgroundColor: '#1594df', borderRadius: 6, borderSkipped: false }]
        },
        options: {
            indexAxis: 'y',
            responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
            scales: { x: { beginAtZero: true, grid: { color: '#f1f5f9' } }, y: { grid: { display: false }, ticks: { font: { size: 10 } } } }
        }
    });
</script>
@endsection
