@section('title', 'Consultas')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    @php $role = ($sessionRole ?? null); @endphp

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Consultas</h1>
            @if($role === 'medico')
            <p class="text-sm text-slate-400 mt-0.5">Solicitações da sua unidade e especialidade</p>
            @else
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Agendamentos e atendimentos</p>
            @endif
        </div>
        <div class="flex flex-wrap items-center gap-2">
            <a href="/consultas/agendar"
                class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                + Solicitar Consulta
            </a>
            @if($role === 'gestor')
            <button onclick="document.getElementById('modal-create-consulta').showModal()"
                class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-lg transition-colors">
                + Inserir Direto
            </button>
            @endif
        </div>
    </div>

    {{-- Filtros --}}
    <form method="GET" action="/consultas" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Status</label>
                <select name="status" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $status === 'Todos' ? 'selected' : '' }}>Todos os status</option>
                    @foreach(['Solicitado','Agendado','Confirmado','Realizado','Pendente','Cancelado'] as $s)
                    <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            @if($role !== 'medico')
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Especialidade</label>
                <select name="especialidade" onchange="this.form.submit()"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-700 bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="Todos" {{ $especialidade === 'Todos' ? 'selected' : '' }}>Todas as especialidades</option>
                    @foreach($especialidades as $e)
                    <option value="{{ $e->especialidade }}" {{ $especialidade === $e->especialidade ? 'selected' : '' }}>{{ $e->especialidade }}</option>
                    @endforeach
                </select>
            </div>
            @endif
        </div>
    </form>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Lista de Consultas</h2>
            <span class="text-xs text-slate-400">{{ count($consultas) }} resultado(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Data</th>
                        <th class="px-4 py-3 font-semibold">Paciente</th>
                        @if($role !== 'paciente')
                        <th class="px-4 py-3 font-semibold">Profissional</th>
                        @endif
                        <th class="px-4 py-3 font-semibold">Especialidade</th>
                        <th class="px-4 py-3 font-semibold">Unidade</th>
                        <th class="px-4 py-3 font-semibold">Status</th>
                        @if(in_array($role, ['gestor', 'medico']))
                        <th class="px-4 py-3 font-semibold">Sintomas / Resultado</th>
                        <th class="px-4 py-3 font-semibold">Ações</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($consultas as $c)
                    @php
                        $badge = match($c->status) {
                            'Realizado'  => 'bg-teal-50 text-teal-700 ring-1 ring-teal-200',
                            'Confirmado' => 'bg-green-50 text-green-700',
                            'Agendado'   => 'bg-blue-50 text-blue-700',
                            'Solicitado' => 'bg-purple-50 text-purple-700',
                            'Pendente'   => 'bg-yellow-50 text-yellow-700',
                            'Cancelado'  => 'bg-red-50 text-red-600',
                            default      => 'bg-slate-50 text-slate-600',
                        };
                        $dataLabel = ($c->status === 'Solicitado')
                            ? 'Pref: ' . date('d/m/Y', strtotime($c->data))
                            : date('d/m/Y H:i', strtotime($c->data));
                    @endphp
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 text-xs text-slate-500 whitespace-nowrap">{{ $dataLabel }}</td>
                        <td class="px-4 py-3 font-medium text-neutral-800">{{ $c->paciente ?? '—' }}</td>
                        @if($role !== 'paciente')
                        <td class="px-4 py-3 text-slate-500 text-xs">
                            {{ $c->profissional ?? ($c->status === 'Solicitado' ? '—' : '—') }}
                        </td>
                        @endif
                        <td class="px-4 py-3 text-slate-500">{{ $c->especialidade }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">{{ $c->unidade ?? '—' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge }}">{{ $c->status }}</span>
                        </td>

                        @if(in_array($role, ['gestor', 'medico']))
                        {{-- Sintomas / Resultado --}}
                        <td class="px-4 py-3 text-xs text-slate-400 max-w-[180px]">
                            @if($c->status === 'Realizado' && $c->resultado)
                            <button type="button"
                                onclick="document.getElementById('modal-resultado-{{ $c->id }}').showModal()"
                                title="Ver resultado"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-teal-600 hover:bg-teal-50 transition-colors">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/>
                                </svg>
                            </button>
                            @elseif($c->sintomas)
                            <button type="button"
                                onclick="document.getElementById('modal-sintomas-{{ $c->id }}').showModal()"
                                title="Ver sintomas"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-purple-600 hover:bg-purple-50 transition-colors">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z"/>
                                </svg>
                            </button>
                            @else
                            <span class="text-slate-300">—</span>
                            @endif
                        </td>
                        {{-- Ações --}}
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                            @if($role === 'medico')
                            @if($c->status !== 'Realizado' && $c->status !== 'Cancelado')
                            <button onclick="document.getElementById('modal-validar-{{ $c->id }}').showModal()" title="Registrar resultado"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-[#1594df] hover:bg-sky-50 transition-colors">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                                </svg>
                            </button>
                            @else
                            <span class="text-slate-300 px-2">—</span>
                            @endif
                            @else
                            <button onclick="document.getElementById('modal-edit-consulta-{{ $c->id }}').showModal()" title="Editar consulta"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                </svg>
                            </button>
                            <button onclick="document.getElementById('modal-del-consulta-{{ $c->id }}').showModal()" title="Excluir consulta"
                                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                </svg>
                            </button>
                            @endif
                            </div>
                        </td>
                        @endif
                    </tr>

                    {{-- Modal resultado --}}
                    @if($c->status === 'Realizado' && $c->resultado)
                    <dialog id="modal-resultado-{{ $c->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800 flex items-center gap-2">
                                    <span class="size-2 rounded-full bg-teal-500 inline-block"></span>
                                    Resultado da Consulta
                                </h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <div class="bg-slate-50 rounded-xl p-3 mb-3 space-y-1 text-sm">
                                <p><span class="text-slate-400 text-xs">Paciente:</span> <strong>{{ $c->paciente ?? '—' }}</strong></p>
                                <p><span class="text-slate-400 text-xs">Profissional:</span> {{ $c->profissional ?? '—' }}</p>
                                <p><span class="text-slate-400 text-xs">Data realização:</span>
                                    {{ $c->realizado_em ? date('d/m/Y H:i', strtotime($c->realizado_em)) : date('d/m/Y', strtotime($c->data)) }}</p>
                            </div>
                            <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Registro do médico</p>
                            <div class="bg-teal-50 border border-teal-100 rounded-xl p-4 text-sm text-slate-700 whitespace-pre-line">{{ $c->resultado }}</div>
                            <div class="mt-4 flex justify-end">
                                <button type="button" onclick="this.closest('dialog').close()"
                                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Fechar</button>
                            </div>
                        </div>
                    </dialog>
                    @endif

                    {{-- Modal sintomas --}}
                    @if(in_array($role, ['gestor', 'medico']) && $c->sintomas)
                    <dialog id="modal-sintomas-{{ $c->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800">Sintomas relatados</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <p class="text-xs text-slate-500 mb-3">{{ $c->paciente ?? '—' }} · Pref. {{ date('d/m/Y', strtotime($c->data)) }}</p>
                            <ul class="space-y-1.5">
                                @foreach(explode(', ', $c->sintomas) as $s)
                                <li class="flex items-center gap-2 text-sm text-slate-700">
                                    <svg class="size-4 text-purple-500 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                    {{ trim($s) }}
                                </li>
                                @endforeach
                            </ul>
                            <div class="mt-4 flex justify-end">
                                <button type="button" onclick="this.closest('dialog').close()"
                                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Fechar</button>
                            </div>
                        </div>
                    </dialog>
                    @endif

                    {{-- Modal validar (médico) --}}
                    @if($role === 'medico')
                    <dialog id="modal-validar-{{ $c->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800">Validar Solicitação</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>

                            {{-- Info da solicitação --}}
                            <div class="bg-slate-50 rounded-xl p-3 mb-4 space-y-1 text-sm">
                                <p><span class="text-slate-400 text-xs">Paciente:</span> <span class="font-medium text-neutral-800">{{ $c->paciente ?? '—' }}</span></p>
                                <p><span class="text-slate-400 text-xs">Especialidade:</span> {{ $c->especialidade }}</p>
                                <p><span class="text-slate-400 text-xs">Data preferencial:</span> {{ date('d/m/Y', strtotime($c->data)) }}</p>
                                @if($c->sintomas)
                                <p class="pt-1"><span class="text-slate-400 text-xs">Sintomas:</span><br>
                                    <span class="text-xs text-slate-600">{{ $c->sintomas }}</span></p>
                                @endif
                            </div>

                            <form method="POST" action="/consultas/{{ $c->id }}/update" class="space-y-3"
                                  id="form-validar-{{ $c->id }}">
            {!! csrf_field() !!}
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Status *</label>
                                    <select name="status" required id="sel-status-{{ $c->id }}"
                                        onchange="toggleResultado('{{ $c->id }}', this.value)"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        @foreach(['Agendado','Confirmado','Realizado','Pendente','Cancelado'] as $s)
                                        <option value="{{ $s }}" {{ $c->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Data e horário *</label>
                                    <input type="datetime-local" name="data" required
                                        value="{{ date('Y-m-d\TH:i', strtotime($c->data)) }}"
                                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                </div>
                                {{-- Campo resultado: aparece apenas quando status = Realizado --}}
                                <div id="resultado-block-{{ $c->id }}"
                                    class="{{ $c->status === 'Realizado' ? '' : 'hidden' }}">
                                    <label class="block text-xs font-medium text-teal-700 mb-1">
                                        Resultado / Registro clínico *
                                        <span class="text-slate-400 font-normal ml-1">— preenchido ao marcar como realizado</span>
                                    </label>
                                    <textarea name="resultado" rows="4"
                                        placeholder="Descreva o resultado da consulta, diagnóstico, orientações ou encaminhamentos..."
                                        class="w-full px-3 py-2 rounded-lg border border-teal-200 bg-teal-50 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300 resize-none">{{ $c->resultado }}</textarea>
                                </div>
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

                    {{-- Modal editar (gestor) --}}
                    @if($role === 'gestor')
                    <dialog id="modal-edit-consulta-{{ $c->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800">Editar Consulta</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <form method="POST" action="/consultas/{{ $c->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Paciente</label>
                                        <select name="paciente_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach($pacientesLista as $pac)
                                            <option value="{{ $pac->id }}" {{ $c->paciente_id == $pac->id ? 'selected' : '' }}>{{ $pac->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Profissional</label>
                                        <select name="profissional_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            <option value="">— Sem profissional —</option>
                                            @foreach($profissionaisLista as $prof)
                                            <option value="{{ $prof->id }}" {{ $c->profissional_id == $prof->id ? 'selected' : '' }}>{{ $prof->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Unidade</label>
                                        <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach($estabelecimentosLista as $est)
                                            <option value="{{ $est->id }}" {{ $c->estabelecimento_id == $est->id ? 'selected' : '' }}>{{ $est->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Data e Hora</label>
                                        <input type="datetime-local" name="data"
                                            value="{{ date('Y-m-d\TH:i', strtotime($c->data)) }}"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                                        <select name="status" id="gest-status-{{ $c->id }}"
                                            onchange="toggleResultado('gest-{{ $c->id }}', this.value)"
                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach(['Solicitado','Agendado','Confirmado','Realizado','Pendente','Cancelado'] as $s)
                                            <option value="{{ $s }}" {{ $c->status === $s ? 'selected' : '' }}>{{ $s }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-xs font-medium text-slate-600 mb-1">Especialidade</label>
                                        <select name="especialidade" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @foreach($especialidadesLista ?? [] as $esp)
                                            <option value="{{ $esp->nome }}" {{ $c->especialidade === $esp->nome ? 'selected' : '' }}>{{ $esp->nome }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-span-2 {{ $c->status === 'Realizado' ? '' : 'hidden' }}"
                                        id="resultado-block-gest-{{ $c->id }}">
                                        <label class="block text-xs font-medium text-teal-700 mb-1">Resultado / Registro clínico</label>
                                        <textarea name="resultado" rows="3"
                                            placeholder="Resultado, diagnóstico, orientações..."
                                            class="w-full px-3 py-2 rounded-lg border border-teal-200 bg-teal-50 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300 resize-none">{{ $c->resultado }}</textarea>
                                    </div>
                                </div>
                                <div class="flex justify-end gap-3 pt-2">
                                    <button type="button" onclick="this.closest('dialog').close()"
                                        class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                                    <button type="submit"
                                        class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Salvar</button>
                                </div>
                            </form>
                        </div>
                    </dialog>

                    <dialog id="modal-del-consulta-{{ $c->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $c->paciente ?? '—' }} · {{ date('d/m/Y', strtotime($c->data)) }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/consultas/{{ $c->id }}/delete">
            {!! csrf_field() !!}
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>
                    @endif

                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhuma consulta encontrada.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('components.pagination', ['page' => $page, 'totalPages' => $totalPages, 'total' => $total])
    </section>

</div>

{{-- Modal criar consulta direto (gestor) --}}
@if($role === 'gestor')
<dialog id="modal-create-consulta" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Inserir Consulta</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="/consultas/store" class="space-y-3">
            {!! csrf_field() !!}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Paciente *</label>
                    <select name="paciente_id" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">Selecionar paciente</option>
                        @foreach($pacientesLista as $pac)
                        <option value="{{ $pac->id }}">{{ $pac->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Profissional</label>
                    <select name="profissional_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">— Sem profissional —</option>
                        @foreach($profissionaisLista as $prof)
                        <option value="{{ $prof->id }}">{{ $prof->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Unidade</label>
                    <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        @foreach($estabelecimentosLista as $est)
                        <option value="{{ $est->id }}">{{ $est->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Data e Hora *</label>
                    <input type="datetime-local" name="data" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
                    <select name="status" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        @foreach(['Agendado','Confirmado','Pendente','Cancelado'] as $s)
                        <option value="{{ $s }}">{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Especialidade *</label>
                    <select name="especialidade" required class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">— Selecione —</option>
                        @foreach($especialidadesLista ?? [] as $esp)
                        <option value="{{ $esp->nome }}">{{ $esp->nome }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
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

@endsection

<script>
// Mostra/oculta o campo resultado conforme o status selecionado
function toggleResultado(prefix, status) {
    var block = document.getElementById('resultado-block-' + prefix);
    if (!block) return;
    if (status === 'Realizado') {
        block.classList.remove('hidden');
    } else {
        block.classList.add('hidden');
    }
}
</script>
