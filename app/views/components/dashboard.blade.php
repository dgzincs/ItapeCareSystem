@section('title', 'Dashboard')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-8 h-full overflow-auto">

    {{-- Cabeçalho --}}
    <div>
        <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">Painel de Saúde</h1>
        <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Dados integrados · Fonte: CNES/DATASUS</p>
    </div>

    {{-- Cards linha 1 --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-[#1594df]">
            <p class="text-sm text-slate-500">Total de Estabelecimentos</p>
            <p class="text-3xl font-bold text-[#1594df] mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Cadastrados no CNES</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-green-500">
            <p class="text-sm text-slate-500">Gestão Municipal</p>
            <p class="text-3xl font-bold text-green-600 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Unidades sob gestão da prefeitura</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-yellow-400">
            <p class="text-sm text-slate-500">Profissionais Ativos</p>
            <p class="text-3xl font-bold text-yellow-500 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Registrados nas unidades</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-red-400">
            <p class="text-sm text-slate-500">Casos Ativos (Dengue)</p>
            <p class="text-3xl font-bold text-red-500 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Notificações em aberto</p>
        </div>
    </section>

    {{-- Cards linha 2 --}}
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-purple-400">
            <p class="text-sm text-slate-500">Leitos Disponíveis</p>
            <p class="text-3xl font-bold text-purple-600 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Total no município</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-orange-400">
            <p class="text-sm text-slate-500">Atendimentos este mês</p>
            <p class="text-3xl font-bold text-orange-500 mt-1">--</p>
            <p class="text-xs text-slate-400 mt-1">Todas as unidades</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 border-l-4 border-l-sky-400">
            <p class="text-sm text-slate-500">Cobertura de Vacinação</p>
            <p class="text-3xl font-bold text-sky-500 mt-1">--%</p>
            <p class="text-xs text-slate-400 mt-1">População de Itapetininga</p>
        </div>
    </section>

    {{-- Mapa + Gráfico --}}
    <section class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-semibold text-neutral-800">Mapa de Focos</h2>
                <div class="flex gap-3 text-xs text-slate-500">
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-red-500 inline-block"></span> Dengue
                    </span>
                    <span class="flex items-center gap-1.5">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#1594df] inline-block"></span> COVID
                    </span>
                </div>
            </div>
            <div id="mapa-focos" class="w-full h-72 rounded-xl bg-slate-50 z-0"></div>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-base font-semibold text-neutral-800 mb-4">Atendimentos por Especialidade</h2>
            <div class="h-72 bg-slate-50 rounded-xl flex items-center justify-center text-slate-400 text-sm">
                Gráfico aqui
            </div>
        </div>

    </section>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Estabelecimentos de Saúde</h2>
            <span class="text-xs text-slate-400">Itapetininga · CNES</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">CNES</th>
                        <th class="px-4 py-3 font-semibold">CNPJ</th>
                        <th class="px-4 py-3 font-semibold">Tipo</th>
                        <th class="px-4 py-3 font-semibold">Gestão</th>
                        <th class="px-4 py-3 font-semibold">Última Atualização</th>
                        <th class="px-4 py-3 font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    {{-- @foreach($estabelecimentos as $item)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $item->nome }}</td>
                        <td class="px-4 py-3 text-[#1594df] font-mono">{{ $item->cnes }}</td>
                        <td class="px-4 py-3 text-slate-500 font-mono">{{ $item->cnpj }}</td>
                        <td class="px-4 py-3 text-slate-600">{{ $item->tipo }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium
                                {{ $item->gestao === 'M' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                                {{ $item->gestao === 'M' ? 'Municipal' : 'Estadual' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-400 text-xs">{{ $item->atualizado_em }}</td>
                        <td class="px-4 py-3">
                            <a href="/estabelecimentos/{{ $item->id }}"
                               class="text-[#1594df] hover:text-[#38aef2] hover:underline text-xs font-medium transition-colors">
                                Ver ficha
                            </a>
                        </td>
                    </tr>
                    @endforeach --}}
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-slate-400 text-sm">
                            Nenhum dado disponível
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

</div>

<script>
    var map = L.map('mapa-focos').setView([-23.5957, -48.0459], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    var focos = [
        {lat: -23.592, lng: -48.048, tipo: 'Dengue'},
        {lat: -23.598, lng: -48.042, tipo: 'COVID'}
    ];

    focos.forEach(function(foco) {
        var color = foco.tipo === 'Dengue' ? '#ef4444' : '#1594df';
        L.circleMarker([foco.lat, foco.lng], {
            radius: 8,
            fillColor: color,
            color: color,
            weight: 1,
            opacity: 1,
            fillOpacity: 0.7
        }).addTo(map).bindPopup(foco.tipo);
    });
</script>
@endsection