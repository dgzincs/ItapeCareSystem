@section('title', 'Dashboard')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    {{-- Cabeçalho --}}
    <div>
        <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">Painel de Saúde</h1>
        <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Dados integrados · Fonte: CNES/DATASUS</p>
    </div>

    {{-- Alerta: solicitações de exclusão pendentes (gestor only) --}}
    @if(($sessionRole ?? null) === 'gestor' && !empty($exclusoesPendentes) && $exclusoesPendentes > 0)
    <div class="flex items-start gap-4 px-5 py-4 rounded-2xl bg-amber-50 border border-amber-200 shadow-sm">
        <svg class="size-5 shrink-0 text-amber-500 mt-0.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
        </svg>
        <div class="flex-1">
            <p class="text-sm font-semibold text-amber-800">
                {{ $exclusoesPendentes }} solicitaç{{ $exclusoesPendentes === 1 ? 'ão' : 'ões' }} de exclusão de dados pendente{{ $exclusoesPendentes === 1 ? '' : 's' }}
            </p>
            <p class="text-xs text-amber-600 mt-0.5">Usuários solicitaram a remoção dos seus dados conforme o Art. 18 da LGPD.</p>
        </div>
        <a href="/usuarios" class="shrink-0 px-3 py-1.5 rounded-lg bg-amber-500 hover:bg-amber-600 text-white text-xs font-medium transition-colors">
            Revisar
        </a>
    </div>
    @endif

    {{-- Cards linha 1 --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Total de Estabelecimentos</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">{{ $totalEstabelecimentos }}</p>
            <p class="text-xs text-slate-400 mt-1">Cadastrados no CNES</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-green-500">
            <p class="text-sm text-slate-500">Gestão Municipal</p>
            <p class="text-3xl font-bold text-green-600 mt-1">{{ $gestaoMunicipal }}</p>
            <p class="text-xs text-slate-400 mt-1">Unidades sob gestão da prefeitura</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-yellow-400">
            <p class="text-sm text-slate-500">Profissionais Ativos</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">{{ $profissionaisAtivos }}</p>
            <p class="text-xs text-slate-400 mt-1">Registrados nas unidades</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Casos Ativos (Dengue)</p>
            <p class="text-3xl font-bold text-red-500 mt-1">{{ $casosAtivos }}</p>
            <p class="text-xs text-slate-400 mt-1">Notificações em aberto</p>
        </div>
    </section>

    {{-- Cards linha 2 --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-purple-400">
            <p class="text-sm text-slate-500">Leitos Disponíveis</p>
            <p class="text-3xl font-bold text-purple-600 mt-1">{{ $leitosDisponiveis }}</p>
            <p class="text-xs text-slate-400 mt-1">Total no município</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-orange-400">
            <p class="text-sm text-slate-500">Atendimentos este mês</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">{{ $atendimentosMes }}</p>
            <p class="text-xs text-slate-400 mt-1">Todas as unidades</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-sky-400">
            <div class="flex items-start justify-between">
                <p class="text-sm text-slate-500">Cobertura de Vacinação</p>
                @if(($sessionRole ?? null) === 'gestor')
                <button onclick="document.getElementById('modal-vacinacao').showModal()"
                    title="Atualizar cobertura"
                    class="text-slate-300 hover:text-sky-500 transition-colors">
                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Zm0 0L19.5 7.125" />
                    </svg>
                </button>
                @endif
            </div>
            <p class="text-3xl font-bold text-sky-500 mt-1">{{ $coberturaVacinacao }}%</p>
            <p class="text-xs text-slate-400 mt-1">Atualizado manualmente pelo gestor</p>
        </div>
    </section>

    {{-- Mapa + Gráfico --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-semibold text-neutral-800">Mapa de Focos</h2>
                <div class="flex gap-3 text-xs text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span> Dengue</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#1594df] inline-block"></span> COVID</span>
                </div>
            </div>
            <div id="mapa-focos" class="w-full h-72 rounded-xl bg-slate-50 z-0"></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Atendimentos por Especialidade</h2>
            <div class="h-72">
                <canvas id="chart-especialidades"></canvas>
            </div>
        </div>
    </section>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Estabelecimentos de Saúde</h2>
            <a href="/establishments" class="text-xs text-[#1594df] hover:underline">Ver todos →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">CNES</th>
                        <th class="px-4 py-3 font-semibold">Tipo</th>
                        <th class="px-4 py-3 font-semibold">Gestão</th>
                        <th class="px-4 py-3 font-semibold">Atualizado</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($estabelecimentos as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">
                            <a href="/establishments/{{ $item->id }}" class="hover:text-[#1594df] hover:underline">{{ $item->nome }}</a>
                        </td>
                        <td class="px-4 py-3 text-[#1594df] font-mono text-xs">{{ $item->cnes }}</td>
                        <td class="px-4 py-3 text-slate-500 text-xs">{{ $item->tipo }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $item->gestao === 'MUNICIPAL' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                {{ ucfirst(strtolower($item->gestao)) }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-400 text-xs">
                            {{ $item->atualizado_em ? date('d/m/Y', strtotime($item->atualizado_em)) : '—' }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum dado disponível</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    // Mapa de Focos
    var map = L.map('mapa-focos').setView([-23.5957, -48.0459], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    var focos = {!! $focosJson !!};
    var cores = { 'Dengue': '#ef4444', 'COVID': '#1594df', 'Influenza': '#f97316' };
    focos.forEach(function(f) {
        var color = cores[f.tipo] || '#64748b';
        L.circleMarker([f.lat, f.lng], { radius: 8, fillColor: color, color: color, weight: 1, opacity: 1, fillOpacity: 0.7 })
         .addTo(map).bindPopup(f.tipo);
    });

    // Gráfico de especialidades
    var ctx = document.getElementById('chart-especialidades').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! $espLabels !!},
            datasets: [{
                label: 'Consultas',
                data: {!! $espData !!},
                backgroundColor: '#1594df',
                borderRadius: 6,
                borderSkipped: false
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                x: { grid: { display: false } }
            }
        }
    });
</script>

{{-- Modal: atualizar cobertura de vacinação (gestor) --}}
@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-vacinacao" class="rounded-2xl shadow-xl p-0 w-full max-w-xs">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Cobertura de Vacinação</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <p class="text-xs text-slate-500 mb-4">Informe o percentual de cobertura vacinal atual do município. Este valor é atualizado manualmente com base nos dados do PNI/DATASUS.</p>
        <form method="POST" action="/configuracoes/vacinacao" class="space-y-4">
            {!! csrf_field() !!}
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Cobertura (%)</label>
                <input type="number" name="valor" value="{{ $coberturaVacinacao }}" min="0" max="100" step="0.1" required
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-sky-300">
            </div>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-sky-500 hover:bg-sky-600 rounded-lg">Salvar</button>
            </div>
        </form>
    </div>
</dialog>
@endif

@endsection
