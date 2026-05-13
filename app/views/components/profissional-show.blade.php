@section('title', $profissional->nome)
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    {{-- Header --}}
    <div class="flex items-start gap-4">
        <a href="/profissionais" class="mt-1 p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-neutral-900 tracking-tight">{{ $profissional->nome }}</h1>
            <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-sky-50 text-sky-700">{{ $profissional->especialidade }}</span>
                @if($profissional->cbo)
                <span class="text-xs text-slate-400 font-mono">CBO {{ $profissional->cbo }}</span>
                @endif
                @if($profissional->cns)
                <span class="text-xs text-slate-400 font-mono">CNS {{ $profissional->cns }}</span>
                @endif
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $profissional->ativo ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                    {{ $profissional->ativo ? 'Ativo' : 'Inativo' }}
                </span>
            </div>
        </div>
    </div>

    {{-- Unidade de atuação --}}
    @if($profissional->estabelecimento)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
            Unidade de Atuação
        </h2>
        <div class="flex flex-wrap items-start justify-between gap-2">
            <div>
                <a href="/establishments/{{ $profissional->estab_id }}" class="text-base font-semibold text-[#1594df] hover:underline">
                    {{ $profissional->estabelecimento }}
                </a>
                @if($profissional->estab_bairro)
                <p class="text-xs text-slate-400 mt-0.5">{{ $profissional->estab_bairro }}</p>
                @endif
                @if($profissional->horario_funcionamento)
                <p class="text-xs text-slate-500 mt-2 whitespace-pre-line">{{ $profissional->horario_funcionamento }}</p>
                @endif
            </div>
            @if($profissional->estab_telefone)
            <p class="text-sm text-slate-600">{{ $profissional->estab_telefone }}</p>
            @endif
        </div>
    </div>
    @endif

    {{-- Agenda futura --}}
    @if(count($agenda) > 0)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-green-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            Próximos Agendamentos
        </h2>
        <div class="space-y-0">
            @foreach($agenda as $c)
            @php
                $statusBadge = match($c->status) {
                    'Confirmado' => 'bg-green-50 text-green-700',
                    'Cancelado'  => 'bg-red-50 text-red-700',
                    default      => 'bg-blue-50 text-blue-700',
                };
            @endphp
            <div class="flex items-center gap-4 py-2.5 border-b border-slate-50 last:border-0">
                <div class="text-center shrink-0 w-12">
                    <p class="text-base font-bold text-neutral-800">{{ date('d', strtotime($c->data)) }}</p>
                    <p class="text-xs text-slate-400 uppercase">{{ date('M', strtotime($c->data)) }}</p>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-neutral-800">{{ $c->paciente ?? '—' }}</p>
                    <p class="text-xs text-slate-500">{{ $c->especialidade }} · {{ date('H:i', strtotime($c->data)) }}</p>
                </div>
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">{{ $c->status }}</span>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Pacientes atendidos --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
            </svg>
            Pacientes Atendidos ({{ count($pacientesAtendidos) }})
        </h2>
        @forelse($pacientesAtendidos as $pa)
        @php $idade = $pa->data_nascimento ? date_diff(date_create($pa->data_nascimento), date_create('today'))->y : null; @endphp
        <div class="flex items-center gap-4 py-2.5 border-b border-slate-50 last:border-0">
            <div class="flex-1">
                @if(($sessionRole ?? null) === 'gestor')
                <a href="/pacientes/{{ $pa->id }}" class="text-sm font-medium text-neutral-800 hover:text-[#1594df] hover:underline">{{ $pa->nome ?? '—' }}</a>
                @else
                <p class="text-sm font-medium text-neutral-800">{{ $pa->nome ?? '—' }}</p>
                @endif
                <p class="text-xs text-slate-400">
                    {{ $pa->sexo === 'F' ? 'Feminino' : ($pa->sexo === 'M' ? 'Masculino' : '') }}{{ $idade ? ' · ' . $idade . ' anos' : '' }}
                </p>
            </div>
            <div class="text-right">
                <p class="text-xs text-slate-500">{{ $pa->total_consultas }} consulta(s)</p>
                <p class="text-xs text-slate-400">Última: {{ $pa->ultima_consulta ? date('d/m/Y', strtotime($pa->ultima_consulta)) : '—' }}</p>
            </div>
        </div>
        @empty
        <p class="text-sm text-slate-400 py-4">Nenhum paciente atendido registrado.</p>
        @endforelse
    </div>

</div>
@endsection
