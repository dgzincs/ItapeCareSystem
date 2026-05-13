@section('title', 'Mapa de Focos')
@extends('layouts.app')
@section('content')
<div class="flex flex-col h-full overflow-hidden">

    {{-- Header --}}
    <div class="px-4 pt-14 pb-4 md:px-8 md:pt-5 md:pb-5 bg-white border-b border-slate-100 flex flex-wrap items-center justify-between gap-3 shrink-0">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Mapa de Focos</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Vigilância geográfica de doenças</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <form method="GET" action="/focos" class="flex items-center gap-2">
                <select name="tipo" onchange="this.form.submit()"
                    class="px-3 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $tipo === 'Todos' ? 'selected' : '' }}>Todos os tipos</option>
                    @foreach($doencasLista as $d)
                    <option value="{{ $d->nome }}" {{ $tipo === $d->nome ? 'selected' : '' }}>{{ $d->nome }}</option>
                    @endforeach
                </select>
            </form>
            @if(($sessionRole ?? null) === 'gestor')
            <button onclick="document.getElementById('modal-create-foco').showModal()"
                class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                + Novo Foco
            </button>
            @endif
        </div>
    </div>

    {{-- Conteúdo: Mapa + Painel lateral --}}
    <div class="flex flex-col md:flex-row flex-1 overflow-hidden">

        {{-- Painel lateral --}}
        <div class="w-full md:w-64 bg-white border-b md:border-b-0 md:border-r border-slate-100 flex flex-col md:shrink-0">

            {{-- Legenda: fixa, não scrolla --}}
            <div class="p-4 md:p-5 shrink-0 border-b border-slate-100">
            <h2 class="text-sm font-semibold text-slate-700 mb-3">Focos Ativos por Tipo</h2>
            @php
                $coresMap = [
                'Dengue'      => '#ef4444',
                'COVID-19'    => '#2563eb',
                'Influenza'   => '#f97316',
                'Tuberculose' => '#854d0e',
                'Pneumonia'   => '#7c3aed',
                'Zika'        => '#d97706',
                'Chikungunya' => '#dc2626',
                'Sarampo'     => '#be185d',
                'Hepatite'    => '#15803d',
                'Febre Amarela' => '#ca8a04',
                'Meningite'   => '#0e7490',
            ];
            $fallbackPalette = ['#64748b','#6366f1','#0891b2','#059669','#b45309','#9333ea'];
            $fallbackIdx = 0;
            @endphp
            @forelse($contagem as $c)
            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                <div class="flex items-center gap-2">
                    @php
                        if (isset($coresMap[$c->tipo])) {
                            $cor = $coresMap[$c->tipo];
                        } else {
                            $cor = $fallbackPalette[$fallbackIdx % count($fallbackPalette)];
                            $coresMap[$c->tipo] = $cor;
                            $fallbackIdx++;
                        }
                    @endphp
                    <span class="w-2.5 h-2.5 rounded-full inline-block shrink-0" style="background: {{ $cor }}"></span>
                    <span class="text-sm text-slate-600">{{ $c->tipo }}</span>
                </div>
                <span class="text-sm font-bold text-neutral-800">{{ $c->total }}</span>
            </div>
            @empty
            <p class="text-sm text-slate-400">Nenhum foco ativo.</p>
            @endforelse
            </div>

            {{-- Lista de focos: scroll independente --}}
            @if(($sessionRole ?? null) === 'gestor')
            <div class="flex-1 overflow-y-auto p-4 md:p-5">
                <h3 class="text-xs font-semibold text-slate-500 mb-3">Gerenciar Focos</h3>
                @forelse($focos as $f)
                <div class="py-2 border-b border-slate-50 last:border-0">
                    <p class="text-xs text-slate-700 font-medium truncate">{{ $f->tipo }} · {{ $f->bairro ?? '—' }}</p>
                    <p class="text-xs text-slate-400 mb-1">{{ $f->data ?? '' }} · {{ $f->status }}</p>
                    <div class="flex gap-1">
                        <button onclick="document.getElementById('modal-edit-foco-{{ $f->id }}').showModal()" title="Editar foco"
                            class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                            </svg>
                        </button>
                        <button onclick="document.getElementById('modal-del-foco-{{ $f->id }}').showModal()" title="Excluir foco"
                            class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                            <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <dialog id="modal-edit-foco-{{ $f->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-base font-semibold text-neutral-800">Editar Foco</h3>
                            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                        </div>
                        <form method="POST" action="/focos/{{ $f->id }}/update" class="space-y-3">
            {!! csrf_field() !!}

                            {{-- Campos ocultos com lat/lng (preenchidos pelo JS) --}}
                            <input type="hidden" name="lat" id="edit-foco-lat-{{ $f->id }}" value="{{ $f->lat }}">
                            <input type="hidden" name="lng" id="edit-foco-lng-{{ $f->id }}" value="{{ $f->lng }}">

                            {{-- CEP --}}
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">CEP do local</label>
                                <div class="flex gap-2">
                                    <input type="text" id="edit-foco-cep-{{ $f->id }}" placeholder="00000-000" maxlength="9"
                                        class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    <button type="button" onclick="buscarCepEdit('{{ $f->id }}')"
                                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg transition-colors whitespace-nowrap">
                                        Buscar CEP
                                    </button>
                                </div>
                                <p id="edit-cep-status-{{ $f->id }}" class="text-xs text-slate-400 mt-1 hidden"></p>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
                                    <select name="tipo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        @foreach($doencasLista as $d)
                                        <option value="{{ $d->nome }}" {{ $f->tipo === $d->nome ? 'selected' : '' }}>{{ $d->nome }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        @foreach(['Ativo','Encerrado'] as $s)
                                        <option value="{{ $s }}" {{ $f->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                                    <input type="text" name="bairro" id="edit-foco-bairro-{{ $f->id }}" value="{{ $f->bairro }}"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Data</label>
                                    <input type="date" name="data" value="{{ $f->data }}"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                            </div>

                            {{-- Localização atual --}}
                            @if($f->lat && $f->lng)
                            <p class="text-[10px] text-slate-400">
                                Localização atual: {{ $f->bairro ?? 'sem bairro' }} ({{ number_format($f->lat,4) }}, {{ number_format($f->lng,4) }}).
                                Busque um CEP para atualizar as coordenadas.
                            </p>
                            @endif

                            <div class="flex justify-end gap-3 pt-2">
                                <button type="button" onclick="this.closest('dialog').close()"
                                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                                <button type="submit"
                                    class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Salvar</button>
                            </div>
                        </form>
                    </div>
                </dialog>

                <dialog id="modal-del-foco-{{ $f->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                    <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                    <p class="text-xs text-slate-400 mb-4">{{ $f->tipo }} · {{ $f->bairro ?? '—' }} ({{ $f->data ?? '' }})</p>
                    <div class="flex justify-end gap-3">
                        <button type="button" onclick="this.closest('dialog').close()"
                            class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                        <form method="POST" action="/focos/{{ $f->id }}/delete">
            {!! csrf_field() !!}
                            <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                        </form>
                    </div>
                </dialog>

                @empty
                <p class="text-xs text-slate-400">Nenhum foco.</p>
                @endforelse
            </div>{{-- fim scroll gerenciar focos --}}
            @endif
        </div>{{-- fim painel lateral --}}

        {{-- Mapa --}}
        <div id="mapa-focos-full" class="flex-1 z-0"></div>
    </div>

</div>

@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-create-foco" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
    <div class="p-6">
        <h3 class="text-base font-semibold text-neutral-800 mb-4">Registrar Novo Foco</h3>
        <form method="POST" action="/focos/store" class="space-y-4" id="form-foco">
            {!! csrf_field() !!}

            {{-- CEP com auto-preenchimento --}}
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">CEP *</label>
                <div class="flex gap-2">
                    <input type="text" id="foco-cep" name="cep" placeholder="00000-000" maxlength="9"
                        class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <button type="button" id="btn-buscar-cep"
                        class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg transition-colors whitespace-nowrap">
                        Buscar CEP
                    </button>
                </div>
                <p id="cep-status" class="text-xs text-slate-400 mt-1 hidden"></p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Tipo *</label>
                    <select name="tipo" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        @foreach($doencasLista as $d)
                        <option value="{{ $d->nome }}">{{ $d->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="Ativo">Ativo</option>
                        <option value="Encerrado">Encerrado</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                    <input type="text" name="bairro" id="foco-bairro"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Data</label>
                    <input type="date" name="data" value="{{ date('Y-m-d') }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
            </div>

            {{-- lat/lng hidden — preenchidos via CEP --}}
            <input type="hidden" name="lat" id="foco-lat" value="-23.5957000">
            <input type="hidden" name="lng" id="foco-lng" value="-48.0459000">

            <p class="text-xs text-slate-400">As coordenadas são calculadas automaticamente pelo CEP informado.</p>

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

<script>
    // ── Mapa ──────────────────────────────────────────────────────────────────
    var map = L.map('mapa-focos-full').setView([-23.5957, -48.0459], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
    }).addTo(map);

    var focos = {!! $focosJson !!};
    var cores = {!! json_encode($coresMap) !!};

    focos.forEach(function(f) {
        var color = cores[f.tipo] || '#64748b';
        L.circleMarker([parseFloat(f.lat), parseFloat(f.lng)], {
            radius: 9,
            fillColor: color,
            color: color,
            weight: 1,
            opacity: 1,
            fillOpacity: 0.75
        }).addTo(map).bindPopup(
            '<b>' + f.tipo + '</b><br>Bairro: ' + (f.bairro || '—') + '<br>Data: ' + f.data + '<br>Status: ' + f.status
        );
    });

    // ── Helpers CEP ───────────────────────────────────────────────────────────
    function formatCep(v) {
        return v.replace(/\D/g, '').replace(/^(\d{5})(\d)/, '$1-$2').substring(0, 9);
    }

    function geocodificarCep(cep, latId, lngId, bairroId, statusId, viaCepData) {
        var statusEl = document.getElementById(statusId);
        var query = encodeURIComponent(
            (viaCepData.logradouro || '') + ', ' + (viaCepData.bairro || '') + ', ' +
            viaCepData.localidade + ', ' + viaCepData.uf + ', Brasil'
        );
        fetch('https://nominatim.openstreetmap.org/search?q=' + query + '&format=json&limit=1', {
            headers: { 'Accept-Language': 'pt-BR' }
        })
        .then(function(r) { return r.json(); })
        .then(function(geo) {
            if (geo && geo.length > 0) {
                document.getElementById(latId).value = parseFloat(geo[0].lat).toFixed(7);
                document.getElementById(lngId).value = parseFloat(geo[0].lon).toFixed(7);
                statusEl.textContent = 'Bairro e coordenadas preenchidos automaticamente.';
                statusEl.className = 'text-xs text-green-600 mt-1';
                return;
            }
            // Fallback: só pelo CEP
            return fetch('https://nominatim.openstreetmap.org/search?postalcode=' + cep + '&country=BR&format=json&limit=1', {
                headers: { 'Accept-Language': 'pt-BR' }
            });
        })
        .then(function(r) { return r ? r.json() : null; })
        .then(function(geo) {
            if (!geo) return;
            if (geo && geo.length > 0) {
                document.getElementById(latId).value = parseFloat(geo[0].lat).toFixed(7);
                document.getElementById(lngId).value = parseFloat(geo[0].lon).toFixed(7);
                statusEl.textContent = 'Bairro preenchido. Coordenadas aproximadas pelo CEP.';
                statusEl.className = 'text-xs text-green-600 mt-1';
            } else {
                document.getElementById(latId).value = '-23.5957000';
                document.getElementById(lngId).value = '-48.0459000';
                statusEl.textContent = 'CEP sem cobertura geográfica — usando centro de Itapetininga como referência.';
                statusEl.className = 'text-xs text-yellow-600 mt-1';
            }
        })
        .catch(function() {
            statusEl.textContent = 'Erro ao buscar coordenadas.';
            statusEl.className = 'text-xs text-red-500 mt-1';
        });
    }

    function buscarCep(cepInputId, latId, lngId, bairroId, statusId) {
        var cepEl    = document.getElementById(cepInputId);
        var statusEl = document.getElementById(statusId);
        var cep      = cepEl.value.replace(/\D/g, '');

        if (cep.length !== 8) {
            statusEl.textContent = 'CEP inválido. Informe 8 dígitos.';
            statusEl.className = 'text-xs text-red-500 mt-1';
            statusEl.classList.remove('hidden');
            return;
        }

        statusEl.textContent = 'Buscando endereço...';
        statusEl.className = 'text-xs text-slate-400 mt-1';
        statusEl.classList.remove('hidden');

        fetch('https://viacep.com.br/ws/' + cep + '/json/')
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.erro) {
                    statusEl.textContent = 'CEP não encontrado.';
                    statusEl.className = 'text-xs text-red-500 mt-1';
                    return;
                }
                var bairroEl = document.getElementById(bairroId);
                if (bairroEl && data.bairro) bairroEl.value = data.bairro;
                statusEl.textContent = 'Calculando coordenadas...';
                geocodificarCep(cep, latId, lngId, bairroId, statusId, data);
            })
            .catch(function() {
                statusEl.textContent = 'Erro ao consultar ViaCEP.';
                statusEl.className = 'text-xs text-red-500 mt-1';
            });
    }

    // ── Criar foco ────────────────────────────────────────────────────────────
    var cepInput = document.getElementById('foco-cep');
    if (cepInput) {
        cepInput.addEventListener('input', function() { this.value = formatCep(this.value); });
        document.getElementById('btn-buscar-cep').addEventListener('click', function() {
            buscarCep('foco-cep', 'foco-lat', 'foco-lng', 'foco-bairro', 'cep-status');
        });
    }

    // ── Editar foco — formatar CEP ao digitar ─────────────────────────────────
    document.querySelectorAll('[id^="edit-foco-cep-"]').forEach(function(el) {
        el.addEventListener('input', function() { this.value = formatCep(this.value); });
    });

    function buscarCepEdit(id) {
        buscarCep(
            'edit-foco-cep-'    + id,
            'edit-foco-lat-'    + id,
            'edit-foco-lng-'    + id,
            'edit-foco-bairro-' + id,
            'edit-cep-status-'  + id
        );
    }
</script>
@endsection
