@section('title', 'Solicitar Consulta')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto max-w-2xl mx-auto">

    {{-- Header --}}
    <div class="flex items-start gap-4">
        <a href="/consultas" class="mt-1 p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">Solicitar Consulta</h1>
            <p class="text-sm text-slate-400 mt-0.5">Sua solicitação será analisada e confirmada pelo médico responsável</p>
        </div>
    </div>

    {{-- Aviso de fluxo --}}
    <div class="bg-amber-50 border border-amber-100 rounded-2xl p-4 flex items-start gap-3">
        <svg class="size-5 text-amber-500 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
        </svg>
        <p class="text-sm text-amber-700">Você está fazendo uma <strong>solicitação</strong>. O médico irá confirmar a data e horário exatos após avaliar a sua necessidade.</p>
    </div>

    {{-- Sugestão de unidade mais próxima --}}
    @if($paciente && $paciente->bairro && count($estabelecimentos) > 0)
    @php $sugerido = $estabelecimentos[0]; @endphp
    @if(strtoupper($sugerido->bairro ?? '') === strtoupper($paciente->bairro))
    <div class="bg-sky-50 border border-sky-100 rounded-2xl p-4 flex items-start gap-3">
        <svg class="size-5 text-[#1594df] mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
        </svg>
        <div>
            <p class="text-sm font-semibold text-sky-800">Unidade mais próxima do seu bairro</p>
            <p class="text-sm text-sky-700">{{ $sugerido->nome }}</p>
            @if($sugerido->bairro)
            <p class="text-xs text-sky-500 mt-0.5">{{ $sugerido->bairro }}{{ $sugerido->horario_funcionamento ? ' · ' . mb_substr($sugerido->horario_funcionamento, 0, 60) . (mb_strlen($sugerido->horario_funcionamento) > 60 ? '…' : '') : '' }}</p>
            @endif
        </div>
    </div>
    @endif
    @endif

    {{-- Formulário --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <form method="POST" action="/consultas/agendar" class="space-y-6" id="form-agendar">
            {!! csrf_field() !!}

            {{-- Especialidade --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Especialidade *</label>
                <select name="especialidade" id="sel-especialidade" required
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Selecione uma especialidade —</option>
                    @foreach($especialidades as $e)
                    <option value="{{ $e->especialidade }}">{{ $e->especialidade }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Estabelecimento (filtrado pela especialidade) --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Unidade de Saúde *</label>
                <select name="estabelecimento_id" id="sel-estab" required
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Selecione a especialidade primeiro —</option>
                    @foreach($estabelecimentos as $e)
                    <option value="{{ $e->id }}"
                        data-bairro="{{ $e->bairro }}"
                        data-horario="{{ $e->horario_funcionamento }}"
                        data-especialidades="{{ $e->especialidades }}"
                        {{ $paciente && strtoupper($e->bairro ?? '') === strtoupper($paciente->bairro ?? '') ? 'data-sugerido=1' : '' }}
                        class="estab-option">
                        {{ $e->nome }}{{ ($paciente && strtoupper($e->bairro ?? '') === strtoupper($paciente->bairro ?? '')) ? ' ★ Próxima' : '' }}
                    </option>
                    @endforeach
                </select>
                <p id="estab-horario" class="text-xs text-slate-400 mt-1 hidden"></p>
            </div>

            {{-- Data preferencial --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Data preferencial *</label>
                <input type="date" name="data" id="inp-date" required
                    min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                    value="{{ date('Y-m-d', strtotime('+3 days')) }}"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                <p class="text-xs text-slate-400 mt-1">O médico confirmará o horário exato ao aceitar a solicitação.</p>
            </div>

            {{-- Sintomas --}}
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-3">Sintomas apresentados</label>
                <p class="text-xs text-slate-400 mb-3">Marque todos que se aplicam. Isso ajuda o médico a avaliar a urgência da sua solicitação.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @php
                    $sintomas = [
                        'Febre',
                        'Tosse',
                        'Falta de ar',
                        'Dor no peito',
                        'Dor abdominal',
                        'Náusea ou vômito',
                        'Diarreia',
                        'Dor de cabeça',
                        'Tontura ou desmaio',
                        'Confusão mental',
                        'Fraqueza (principalmente em um lado do corpo)',
                        'Dor ao urinar',
                        'Manchas ou lesões na pele',
                        'Sangramento',
                        'Inchaço (edema)',
                    ];
                    @endphp
                    @foreach($sintomas as $s)
                    <label class="flex items-start gap-2.5 p-2.5 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer transition-colors has-[:checked]:bg-sky-50 has-[:checked]:border-sky-200">
                        <input type="checkbox" name="sintomas[]" value="{{ $s }}"
                            class="mt-0.5 h-4 w-4 rounded border-slate-300 text-[#1594df] focus:ring-[#1594df]/30 accent-[#1594df]">
                        <span class="text-sm text-slate-700">{{ $s }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            {{-- Paciente (apenas gestor seleciona outro) --}}
            @if(($sessionRole ?? null) === 'gestor')
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Paciente *</label>
                <select name="paciente_id" required
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Selecione o paciente —</option>
                    @foreach($pacientesLista as $pac)
                    <option value="{{ $pac->id }}" {{ ($paciente && $pac->id == $paciente->id) ? 'selected' : '' }}>{{ $pac->nome }}</option>
                    @endforeach
                </select>
            </div>
            @else
            <input type="hidden" name="paciente_id" value="{{ ($sessionPacId ?? null) }}">
            @endif

            <div class="pt-2 flex gap-3 justify-end">
                <a href="/consultas" class="px-4 py-2.5 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</a>
                <button type="submit"
                    class="px-6 py-2.5 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                    Enviar Solicitação
                </button>
            </div>
        </form>
    </div>

</div>

<script>
    var selEsp    = document.getElementById('sel-especialidade');
    var selEstab  = document.getElementById('sel-estab');
    var horarioEl = document.getElementById('estab-horario');
    var espEstabMap = {!! $espEstabMapJson !!};

    function filterEstabs() {
        var esp  = selEsp.value;
        var allowed = esp ? (espEstabMap[esp] || []) : null;
        var opts = selEstab.querySelectorAll('.estab-option');
        var anyVisible = false;

        opts.forEach(function(o) {
            var show = !allowed || allowed.indexOf(o.value) !== -1;
            o.style.display = show ? '' : 'none';
            if (show) anyVisible = true;
        });

        // Resetar placeholder
        selEstab.options[0].text = anyVisible
            ? '— Selecione a unidade —'
            : '— Nenhuma unidade disponível para esta especialidade —';

        // Se a opção selecionada ficou oculta, deselecionar
        var sel = selEstab.options[selEstab.selectedIndex];
        if (sel && sel.style.display === 'none') {
            selEstab.value = '';
            horarioEl.classList.add('hidden');
        }

        // Pré-selecionar unidade sugerida se visível
        if (esp) {
            opts.forEach(function(o) {
                if (o.dataset.sugerido && o.style.display !== 'none' && !selEstab.value) {
                    selEstab.value = o.value;
                    updateHorario();
                }
            });
        }
    }

    function updateHorario() {
        var opt = selEstab.options[selEstab.selectedIndex];
        var h   = opt ? opt.dataset.horario : '';
        if (h) {
            horarioEl.textContent = '🕐 ' + h;
            horarioEl.classList.remove('hidden');
        } else {
            horarioEl.classList.add('hidden');
        }
    }

    selEsp.addEventListener('change', filterEstabs);
    selEstab.addEventListener('change', updateHorario);

    // Estado inicial: ocultar todas as unidades até escolher especialidade
    filterEstabs();
</script>
@endsection
