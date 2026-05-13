@section('title', 'Relatórios')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div>
        <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Relatórios</h1>
        <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Análise de consultas e atendimentos</p>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="/reports" id="form-reports" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Data início</label>
                <input type="date" name="data_inicio" value="{{ $dataInicio }}"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Data fim</label>
                <input type="date" name="data_fim" value="{{ $dataFim }}"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"/>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Especialidade</label>
                <select name="tipo" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $tipo === 'Todos' ? 'selected' : '' }}>Todas as especialidades</option>
                    @foreach(['Clínica Geral','Cardiologia','Pediatria','Ortopedia','Dermatologia','Neurologia','Ginecologia','Psiquiatria'] as $e)
                    <option value="{{ $e }}" {{ $tipo === $e ? 'selected' : '' }}>{{ $e }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mt-3">
            <button type="submit" class="px-5 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">Filtrar</button>
        </div>
    </form>

    {{-- Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Total de Consultas</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">{{ $totalConsultas }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-green-500">
            <p class="text-sm text-slate-500">Confirmadas</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $confirmadas }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Canceladas</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $canceladas }}</p>
        </div>
    </section>

    {{-- Gráficos --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Evolução de Consultas</h2>
            <div class="h-56"><canvas id="chart-evolucao"></canvas></div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Por Especialidade</h2>
            <div class="h-56"><canvas id="chart-tipo"></canvas></div>
        </div>
    </section>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-base font-semibold text-neutral-800 mb-4">Detalhamento</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Data</th>
                        <th class="px-4 py-3 font-semibold">Paciente</th>
                        <th class="px-4 py-3 font-semibold">Especialidade</th>
                        <th class="px-4 py-3 font-semibold">Unidade</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($consultas as $c)
                    @php
                        $badge = match($c->status) {
                            'Confirmado' => 'bg-green-50 text-green-700',
                            'Agendado'   => 'bg-blue-50 text-blue-700',
                            'Pendente'   => 'bg-yellow-50 text-yellow-700',
                            'Cancelado'  => 'bg-red-50 text-red-600',
                            default      => 'bg-slate-50 text-slate-600',
                        };
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 text-xs text-slate-500">{{ date('d/m/Y', strtotime($c->data)) }}</td>
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $c->paciente ?? '—' }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $c->especialidade }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $c->unidade ?? '—' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ $c->status }}</span></td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum resultado para o período selecionado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    new Chart(document.getElementById('chart-evolucao'), {
        type: 'line',
        data: {
            labels: {!! $evolucaoLabels !!},
            datasets: [{ label: 'Consultas', data: {!! $evolucaoData !!}, borderColor: '#1594df', backgroundColor: 'rgba(21,148,223,0.1)', tension: 0.4, fill: true, pointRadius: 3 }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, grid: { color: '#f1f5f9' } }, x: { grid: { display: false } } } }
    });

    new Chart(document.getElementById('chart-tipo'), {
        type: 'doughnut',
        data: {
            labels: {!! $tipoLabels !!},
            datasets: [{ data: {!! $tipoData !!}, backgroundColor: ['#1594df','#22c55e','#f59e0b','#ef4444','#8b5cf6','#f97316','#06b6d4','#ec4899'], borderWidth: 2, borderColor: '#fff' }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } } } }
    });
</script>
@endsection
