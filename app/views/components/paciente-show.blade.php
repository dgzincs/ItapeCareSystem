@section('title', $paciente->nome)
@extends('layouts.app')
@section('content')
@php
    $role                  = $_SESSION['user_role']       ?? null;
    $myPacId               = $_SESSION['paciente_id']     ?? null;
    $myProfId              = $_SESSION['profissional_id'] ?? null;
    $minhaPropria          = ($role === 'paciente' && (int)$myPacId === (int)$paciente->id);
    $podeEditar            = ($role === 'gestor' || $minhaPropria);
    $podeClinicos          = $podeClinicos ?? in_array($role, ['gestor', 'medico']);
    $podeVerificar         = $podeClinicos; // médico ou gestor podem verificar identidade
    $identidadeVerificada  = !empty($paciente->identidade_verificada) && (int)$paciente->identidade_verificada === 1;
@endphp
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    {{-- Header --}}
    <div class="flex items-start gap-4">
        @if(in_array($role, ['gestor', 'medico']))
        <a href="/pacientes" class="mt-1 p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors" title="Voltar para pacientes">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        @endif
        <div class="flex-1 min-w-0">
            <h1 class="text-2xl font-bold text-neutral-900 tracking-tight truncate">{{ $paciente->nome }}</h1>
            <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                @if($paciente->cartao_sus)
                <span class="text-sm text-slate-400 font-mono">SUS {{ \App\Controllers\AppController::mascarSus($paciente->cartao_sus) }}</span>
                @endif
                @if($paciente->tipo_sanguineo)
                <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-700">{{ $paciente->tipo_sanguineo }}</span>
                @endif
                @if($identidadeVerificada)
                <span class="flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700 border border-green-200">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                    Identidade verificada
                </span>
                @elseif($podeVerificar)
                <span class="flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                    <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                    Identidade pendente
                </span>
                @endif
                @if($paciente->plano_saude)
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $paciente->plano_saude }}</span>
                @endif
                @if($paciente->data_nascimento)
                @php $idade = date_diff(date_create($paciente->data_nascimento), date_create('today'))->y; @endphp
                <span class="text-xs text-slate-400">{{ $idade }} anos</span>
                @endif
            </div>
        </div>
        <div class="flex gap-2 flex-wrap justify-end shrink-0">
            @if($podeEditar)
            <button onclick="document.getElementById('modal-edit-paciente').showModal()"
                class="px-4 py-2 border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
                Dados Pessoais
            </button>
            @endif
            <a href="/consultas/agendar" class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                + Agendar
            </a>
            @if($role === 'gestor')
            <button onclick="document.getElementById('modal-doc-upload').showModal()"
                class="px-4 py-2 border border-slate-200 text-slate-700 text-sm font-medium rounded-lg hover:bg-slate-50 transition-colors">
                Documento
            </button>
            @endif
            <button onclick="window.print()"
                title="Imprimir prontuário"
                class="p-2 border border-slate-200 text-slate-500 rounded-lg hover:bg-slate-50 transition-colors print:hidden">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Barra de identidade pendente (médico/gestor) --}}
    @if($podeVerificar && !$identidadeVerificada)
    <div class="flex items-center justify-between px-5 py-3 rounded-xl bg-amber-50 border border-amber-200">
        <div class="flex items-center gap-2 text-sm text-amber-800">
            <svg class="size-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
            </svg>
            <span>
                <strong>Identidade não verificada</strong> —
                @if($paciente->rg) RG {{ $paciente->rg }} informado mas ainda não confirmado. @else nenhum documento de identidade registrado. @endif
            </span>
        </div>
        <button onclick="document.getElementById('modal-verificar-identidade').showModal()"
            class="shrink-0 px-4 py-1.5 bg-amber-500 hover:bg-amber-600 text-white text-sm font-medium rounded-lg transition-colors">
            Verificar identidade
        </button>
    </div>
    @endif

    {{-- Dados pessoais + Endereço --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Dados pessoais --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                </svg>
                Dados Pessoais
            </h2>
            <dl class="space-y-2 text-sm">
                @if($paciente->cpf)
                <div class="flex justify-between items-center">
                    <dt class="text-slate-400">CPF</dt>
                    <dd class="font-mono text-slate-700 flex items-center gap-1.5">
                        <span id="cpf-show-masked">{{ \App\Controllers\AppController::mascarCpf($paciente->cpf) }}</span>
                        @if($role === 'gestor' || $minhaPropria)
                        <span id="cpf-show-full" class="hidden">{{ $paciente->cpf }}</span>
                        <button type="button" onclick="toggleCpfShow()" title="Revelar CPF"
                            class="text-slate-300 hover:text-slate-500 transition-colors">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                        </button>
                        @endif
                    </dd>
                </div>
                @endif
                @if($paciente->data_nascimento)
                <div class="flex justify-between"><dt class="text-slate-400">Nascimento</dt><dd class="text-slate-700">{{ date('d/m/Y', strtotime($paciente->data_nascimento)) }}</dd></div>
                @endif
                @if($paciente->sexo)
                <div class="flex justify-between"><dt class="text-slate-400">Sexo</dt><dd class="text-slate-700">{{ $paciente->sexo === 'M' ? 'Masculino' : ($paciente->sexo === 'F' ? 'Feminino' : 'Outro') }}</dd></div>
                @endif
                @if($paciente->telefone)
                <div class="flex justify-between"><dt class="text-slate-400">Telefone</dt><dd class="text-slate-700">{{ $paciente->telefone }}</dd></div>
                @endif
                @if($paciente->nome_emergencia)
                <div class="pt-2 mt-2 border-t border-slate-50">
                    <dt class="text-slate-400 mb-0.5">Emergência</dt>
                    <dd class="text-slate-700">{{ $paciente->nome_emergencia }} — {{ $paciente->telefone_emergencia ?? '—' }}</dd>
                </div>
                @endif
            </dl>
        </div>

        {{-- Endereço --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                Endereço
            </h2>
            @if($paciente->logradouro || $paciente->bairro)
            <dl class="space-y-1 text-sm text-slate-600">
                @if($paciente->logradouro)
                <dd>{{ $paciente->logradouro }}{{ $paciente->numero ? ', ' . $paciente->numero : '' }}{{ $paciente->complemento ? ' – ' . $paciente->complemento : '' }}</dd>
                @endif
                @if($paciente->bairro)<dd class="text-slate-500">{{ $paciente->bairro }}</dd>@endif
                <dd class="text-slate-500">{{ $paciente->municipio ?? 'Itapetininga' }}{{ $paciente->uf ? ' – ' . $paciente->uf : '' }}{{ $paciente->cep ? '  ·  CEP ' . $paciente->cep : '' }}</dd>
            </dl>
            @else
            <p class="text-sm text-slate-400">Endereço não informado.</p>
            @endif
        </div>
    </div>

    {{-- Card: Identificação (RG + documento) — visível para médico/gestor --}}
    @if($podeVerificar || $paciente->rg)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                <svg class="size-4 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                </svg>
                Identificação Civil
                @if($identidadeVerificada)
                <span class="ml-1 flex items-center gap-1 text-xs font-normal text-green-600">
                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z"/></svg>
                    Verificada em {{ $paciente->identidade_verificada_em ? date('d/m/Y', strtotime($paciente->identidade_verificada_em)) : '—' }}
                </span>
                @endif
            </h2>
            @if($podeVerificar && !$identidadeVerificada)
            <button onclick="document.getElementById('modal-verificar-identidade').showModal()"
                class="text-xs text-amber-600 hover:underline flex items-center gap-1">
                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
                Verificar
            </button>
            @elseif($podeEditar)
            <button onclick="document.getElementById('modal-edit-paciente').showModal()" title="Editar dados do paciente"
                class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-400 hover:bg-slate-100 transition-colors">
                <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                </svg>
            </button>
            @endif
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <dl class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-400">RG</dt>
                    <dd class="font-mono text-slate-700 text-right">
                        {{ $paciente->rg ?: '—' }}
                        @if($paciente->rg_orgao)<span class="text-slate-400 font-sans"> / {{ $paciente->rg_orgao }}{{ $paciente->rg_uf ? '-' . $paciente->rg_uf : '' }}</span>@endif
                    </dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400">CPF</dt>
                    <dd class="font-mono text-slate-700">{{ $paciente->cpf ? \App\Controllers\AppController::mascarCpf($paciente->cpf) : '—' }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-400">Status</dt>
                    <dd>
                        @if($identidadeVerificada)
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-green-50 text-green-700">Verificada</span>
                        @else
                        <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-amber-50 text-amber-700">Pendente de verificação</span>
                        @endif
                    </dd>
                </div>
            </dl>
            <div>
                @if($docIdentidade)
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Documento enviado</p>
                <div class="flex items-center gap-3 p-3 rounded-xl bg-slate-50 border border-slate-100">
                    @php
                        $ext = strtolower(pathinfo($docIdentidade->nome_original ?? '', PATHINFO_EXTENSION));
                        $isImg = in_array($ext, ['jpg','jpeg','png']);
                    @endphp
                    @if($isImg)
                    <a href="/documentos/{{ $docIdentidade->id }}" target="_blank">
                        <img src="/documentos/{{ $docIdentidade->id }}" alt="RG" class="h-14 w-20 object-cover rounded-lg border border-slate-200">
                    </a>
                    @else
                    <div class="h-14 w-14 rounded-lg bg-slate-200 flex items-center justify-center">
                        <svg class="size-6 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                    </div>
                    @endif
                    <div class="flex-1 min-w-0">
                        <p class="text-xs font-medium text-slate-700 truncate">{{ $docIdentidade->nome_original }}</p>
                        <p class="text-xs text-slate-400">{{ date('d/m/Y', strtotime($docIdentidade->data_upload)) }}</p>
                        <a href="/documentos/{{ $docIdentidade->id }}" target="_blank"
                            class="text-xs text-[#1594df] hover:underline">Abrir documento</a>
                    </div>
                </div>
                @else
                <p class="text-xs text-slate-400 italic mt-1">Nenhum documento de identidade enviado.
                    @if($podeVerificar) Use o botão <strong>Documento</strong> para enviar um scan do RG.@endif
                </p>
                @endif
            </div>
        </div>
    </div>
    @endif

    {{-- Dados Clínicos — listas editáveis --}}
    @if($podeClinicos || count($alergias) || count($medicamentos) || count($observacoes))
    <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-5 space-y-5">
        <h2 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
            <svg class="size-4 text-red-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            Informações Clínicas
            <span class="text-xs font-normal text-slate-400">— gerenciado pelo médico</span>
        </h2>

        @php
            $secoes = [
                ['tipo' => 'alergia',    'label' => 'Alergias',           'cor' => 'red',    'items' => $alergias],
                ['tipo' => 'medicamento','label' => 'Medicamentos em uso', 'cor' => 'orange', 'items' => $medicamentos],
                ['tipo' => 'observacao', 'label' => 'Observações',         'cor' => 'slate',  'items' => $observacoes],
            ];
        @endphp

        @foreach($secoes as $sec)
        <div>
            <div class="flex items-center justify-between mb-2">
                <p class="text-xs font-semibold text-{{ $sec['cor'] }}-500 uppercase tracking-wider">{{ $sec['label'] }}</p>
                @if($podeClinicos)
                <button onclick="document.getElementById('modal-add-{{ $sec['tipo'] }}').showModal()"
                    class="inline-flex items-center gap-1 text-xs text-{{ $sec['cor'] }}-500 hover:underline">
                    <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    Adicionar
                </button>
                @endif
            </div>

            @if(count($sec['items']))
            <ul class="space-y-1.5">
                @foreach($sec['items'] as $item)
                <li class="flex items-start justify-between gap-3 bg-{{ $sec['cor'] }}-50 border border-{{ $sec['cor'] }}-100 rounded-lg px-3 py-2 text-sm group">
                    <div class="flex-1">
                        <p class="text-slate-800">{{ $item->descricao }}</p>
                        @if($item->prof_nome)
                        <p class="text-[10px] text-slate-400 mt-0.5">{{ $item->prof_nome }} · {{ date('d/m/Y', strtotime($item->created_at)) }}</p>
                        @endif
                    </div>
                    @if($podeClinicos)
                    <div class="flex items-center gap-1 shrink-0 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick="document.getElementById('modal-edit-rc-{{ $item->id }}').showModal()"
                            title="Editar"
                            class="p-1 rounded text-slate-400 hover:text-{{ $sec['cor'] }}-600 hover:bg-white transition-colors">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L6.832 19.82a4.5 4.5 0 0 1-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 0 1 1.13-1.897L16.863 4.487Z"/>
                            </svg>
                        </button>
                        <button onclick="document.getElementById('modal-del-rc-{{ $item->id }}').showModal()"
                            title="Remover"
                            class="p-1 rounded text-slate-400 hover:text-red-500 hover:bg-white transition-colors">
                            <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                            </svg>
                        </button>
                    </div>

                    {{-- Modal editar item --}}
                    <dialog id="modal-edit-rc-{{ $item->id }}" class="rounded-xl shadow-xl p-0 w-full max-w-sm">
                        <div class="p-5">
                            <div class="flex items-center justify-between mb-3">
                                <h3 class="text-sm font-semibold text-neutral-800">Editar {{ $sec['label'] }}</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <form method="POST" action="/registros-clinicos/{{ $item->id }}/update">
                                {!! csrf_field() !!}
                                <textarea name="descricao" rows="3" required
                                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 resize-none">{{ $item->descricao }}</textarea>
                                <div class="flex justify-end gap-2 mt-3">
                                    <button type="button" onclick="this.closest('dialog').close()"
                                        class="px-3 py-1.5 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                                    <button type="submit"
                                        class="px-3 py-1.5 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Salvar</button>
                                </div>
                            </form>
                        </div>
                    </dialog>

                    {{-- Modal confirmar remoção --}}
                    <dialog id="modal-del-rc-{{ $item->id }}" class="rounded-xl shadow-xl p-5 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Remover registro?</p>
                        <p class="text-xs text-slate-400 mb-4 truncate">{{ $item->descricao }}</p>
                        <div class="flex justify-end gap-2">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-3 py-1.5 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/registros-clinicos/{{ $item->id }}/delete">
                                {!! csrf_field() !!}
                                <button type="submit" class="px-3 py-1.5 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Remover</button>
                            </form>
                        </div>
                    </dialog>
                    @endif
                </li>
                @endforeach
            </ul>
            @else
            <p class="text-xs text-slate-400 italic py-1">Nenhuma {{ strtolower($sec['label']) }} registrada.</p>
            @endif
        </div>
        @endforeach

        {{-- Modais de adição --}}
        @if($podeClinicos)
        @foreach($secoes as $sec)
        <dialog id="modal-add-{{ $sec['tipo'] }}" class="rounded-xl shadow-xl p-0 w-full max-w-sm">
            <div class="p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm font-semibold text-neutral-800">Adicionar {{ $sec['label'] }}</h3>
                    <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                </div>
                <form method="POST" action="/pacientes/{{ $paciente->id }}/registro-clinico">
                    {!! csrf_field() !!}
                    <input type="hidden" name="tipo" value="{{ $sec['tipo'] }}">
                    <textarea name="descricao" rows="3" required placeholder="Descreva..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 resize-none"></textarea>
                    <div class="flex justify-end gap-2 mt-3">
                        <button type="button" onclick="this.closest('dialog').close()"
                            class="px-3 py-1.5 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                        <button type="submit"
                            class="px-3 py-1.5 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Adicionar</button>
                    </div>
                </form>
            </div>
        </dialog>
        @endforeach
        @endif
    </div>
    @endif

    {{-- Consultas --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                </svg>
                Histórico de Consultas ({{ count($consultas) }})
            </h2>
            <a href="/consultas/agendar" class="text-xs text-[#1594df] hover:underline">+ Agendar</a>
        </div>
        @forelse($consultas as $c)
        @php
            $statusBadge = match($c->status) {
                'Realizado'  => 'bg-teal-50 text-teal-700 ring-1 ring-teal-200',
                'Confirmado' => 'bg-green-50 text-green-700',
                'Cancelado'  => 'bg-red-50 text-red-700',
                'Pendente'   => 'bg-yellow-50 text-yellow-700',
                'Solicitado' => 'bg-purple-50 text-purple-700',
                default      => 'bg-blue-50 text-blue-700',
            };
        @endphp
        <div class="py-3 border-b border-slate-50 last:border-0">
            <div class="flex items-start gap-4">
                <div class="text-center shrink-0 w-12">
                    <p class="text-lg font-bold text-neutral-800">{{ date('d', strtotime($c->realizado_em ?? $c->data)) }}</p>
                    <p class="text-xs text-slate-400 uppercase">{{ date('M/y', strtotime($c->realizado_em ?? $c->data)) }}</p>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium text-neutral-800">{{ $c->especialidade }}</p>
                    <p class="text-xs text-slate-500">{{ $c->profissional ?? '—' }} · {{ $c->unidade ?? '—' }}</p>
                </div>
                <div class="flex flex-col items-end gap-1.5 shrink-0">
                    <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">{{ $c->status }}</span>
                    @if($podeClinicos && $c->status !== 'Realizado' && $c->status !== 'Cancelado')
                    <button onclick="document.getElementById('modal-realizar-prontuario-{{ $c->id }}').showModal()"
                        class="flex items-center gap-1 px-2.5 py-1 rounded-lg bg-teal-50 border border-teal-200 text-xs font-medium text-teal-700 hover:bg-teal-100 transition-colors">
                        <svg class="size-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                        </svg>
                        Registrar resultado
                    </button>
                    @endif
                </div>
            </div>
            @if(!empty($c->resultado))
            <div class="mt-2 ml-16 bg-teal-50 border border-teal-100 rounded-lg px-3 py-2 text-xs text-slate-700 whitespace-pre-line">
                <span class="font-semibold text-teal-700">Resultado:</span> {{ $c->resultado }}
            </div>
            @endif
        </div>
        @empty
        <p class="text-sm text-slate-400 py-4">Nenhuma consulta registrada.</p>
        @endforelse
    </div>

    {{-- Modais "Registrar resultado" inline no prontuário (médico/gestor) --}}
    @if($podeClinicos)
    @foreach($consultas as $c)
    @if($c->status !== 'Realizado' && $c->status !== 'Cancelado')
    <dialog id="modal-realizar-prontuario-{{ $c->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-neutral-800 flex items-center gap-2">
                    <span class="size-2 rounded-full bg-teal-500 inline-block"></span>
                    Registrar Resultado
                </h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <div class="bg-slate-50 rounded-xl p-3 mb-4 space-y-0.5 text-sm">
                <p><span class="text-slate-400 text-xs">Especialidade:</span> <strong>{{ $c->especialidade }}</strong></p>
                <p><span class="text-slate-400 text-xs">Profissional:</span> {{ $c->profissional ?? '—' }}</p>
                <p><span class="text-slate-400 text-xs">Data agendada:</span> {{ date('d/m/Y H:i', strtotime($c->data)) }}</p>
            </div>
            <form method="POST" action="/consultas/{{ $c->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                <input type="hidden" name="status" value="Realizado">
                <input type="hidden" name="data" value="{{ date('Y-m-d\TH:i', strtotime($c->data)) }}">
                <div>
                    <label class="block text-xs font-medium text-teal-700 mb-1">
                        Resultado / Registro clínico *
                    </label>
                    <textarea name="resultado" rows="5" required
                        placeholder="Descreva diagnóstico, orientações, medicamentos prescritos ou encaminhamentos..."
                        class="w-full px-3 py-2 rounded-lg border border-teal-200 bg-teal-50 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300 resize-none"></textarea>
                </div>
                <p class="text-xs text-slate-400">Esta ação marcará a consulta como <strong>Realizada</strong> e registrará o resultado no prontuário.</p>
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="this.closest('dialog').close()"
                        class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg">Salvar resultado</button>
                </div>
            </form>
        </div>
    </dialog>
    @endif
    @endforeach
    @endif

    {{-- Documentos --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
                Documentos ({{ count($documentos) }})
            </h2>
            <button onclick="document.getElementById('modal-doc-upload').showModal()"
                class="text-xs text-[#1594df] hover:underline">+ Enviar</button>
        </div>
        @forelse($documentos as $doc)
        <div class="flex items-center gap-4 py-2.5 border-b border-slate-50 last:border-0">
            <div class="size-8 rounded-lg bg-slate-100 flex items-center justify-center shrink-0">
                <svg class="size-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                </svg>
            </div>
            <div class="flex-1">
                <p class="text-sm font-medium text-neutral-800">{{ $doc->nome_original ?? $doc->tipo }}</p>
                <p class="text-xs text-slate-400">{{ $doc->tipo }}{{ $doc->profissional ? ' · ' . $doc->profissional : '' }} · {{ date('d/m/Y', strtotime($doc->data_upload)) }}</p>
                @if($doc->descricao)
                <p class="text-xs text-slate-500 mt-0.5">{{ $doc->descricao }}</p>
                @endif
            </div>
            @if($doc->caminho)
            <a href="/documentos/{{ $doc->id }}" target="_blank" class="text-xs text-[#1594df] hover:underline shrink-0">Abrir</a>
            @endif
        </div>
        @empty
        <p class="text-sm text-slate-400 py-4">Nenhum documento enviado.</p>
        @endforelse
    </div>

    {{-- Evoluções Clínicas --}}
    @if($podeClinicos || !empty($evolucoes))
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                <svg class="size-4 text-teal-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25Z" />
                </svg>
                Evoluções Clínicas ({{ count($evolucoes) }})
            </h2>
            @if($podeEvolucao)
            <button onclick="document.getElementById('modal-nova-evolucao').showModal()"
                class="text-xs text-teal-600 hover:underline flex items-center gap-1">
                <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                Nova Evolução
            </button>
            @endif
        </div>

        @forelse($evolucoes as $evo)
        @php $cur = $evo['current']; $root = $evo['root']; @endphp
        <div class="border border-slate-100 rounded-xl mb-3 overflow-hidden">
            {{-- Cabeçalho da evolução --}}
            <div class="flex items-center justify-between px-4 py-2.5 bg-teal-50">
                <div class="flex items-center gap-2 text-sm">
                    <span class="font-medium text-teal-800">{{ $cur->profissional_nome ?? 'Sistema' }}</span>
                    @if($cur->profissional_esp)
                    <span class="text-xs text-teal-600 bg-teal-100 px-2 py-0.5 rounded-full">{{ $cur->profissional_esp }}</span>
                    @endif
                </div>
                <div class="flex items-center gap-3">
                    <span class="text-xs text-teal-600">{{ date('d/m/Y H:i', strtotime($cur->created_at)) }}</span>
                    @if($evo['has_history'])
                    <span class="text-xs text-slate-400">
                        {{ count($evo['versoes']) }} edição(ões)
                    </span>
                    @endif
                    @if($podeEvolucao)
                    <button onclick="document.getElementById('modal-editar-evolucao-{{ $root->id }}').showModal()"
                        class="text-xs text-teal-600 hover:underline">Editar</button>
                    @endif
                </div>
            </div>

            {{-- Conteúdo --}}
            <div class="px-4 py-3 text-sm space-y-2">
                @if($cur->tipo_sanguineo)
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Tipo Sanguíneo</span>
                    <p class="text-slate-800">{{ $cur->tipo_sanguineo }}</p>
                </div>
                @endif
                @if($cur->alergias)
                <div>
                    <span class="text-xs font-semibold text-red-500 uppercase tracking-wide">Alergias</span>
                    <p class="text-slate-800 whitespace-pre-line">{{ $cur->alergias }}</p>
                </div>
                @endif
                @if($cur->medicamentos)
                <div>
                    <span class="text-xs font-semibold text-orange-500 uppercase tracking-wide">Medicamentos</span>
                    <p class="text-slate-800 whitespace-pre-line">{{ $cur->medicamentos }}</p>
                </div>
                @endif
                @if($cur->observacoes)
                <div>
                    <span class="text-xs font-semibold text-slate-500 uppercase tracking-wide">Observações</span>
                    <p class="text-slate-800 whitespace-pre-line">{{ $cur->observacoes }}</p>
                </div>
                @endif
                @if(!$cur->tipo_sanguineo && !$cur->alergias && !$cur->medicamentos && !$cur->observacoes)
                <p class="text-slate-400 italic">Nenhum dado registrado.</p>
                @endif
                @if($cur->documento_id)
                <div class="pt-1">
                    <a href="/documentos/{{ $cur->documento_id }}" target="_blank"
                        class="inline-flex items-center gap-1 text-xs text-[#1594df] hover:underline">
                        <svg class="size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                        </svg>
                        Ver documento vinculado
                    </a>
                </div>
                @endif
            </div>

            {{-- Histórico de versões (colapsável) --}}
            @if($evo['has_history'])
            <details class="border-t border-slate-100">
                <summary class="px-4 py-2 text-xs text-slate-400 cursor-pointer hover:bg-slate-50 transition-colors">
                    Ver histórico de edições ({{ count($evo['versoes']) }})
                </summary>
                <div class="divide-y divide-slate-50">
                    @foreach($evo['versoes'] as $i => $ver)
                    @if($i > 0) {{-- pular versão mais recente (já exibida acima) --}}
                    <div class="px-4 py-3 bg-slate-50 text-sm space-y-1">
                        <p class="text-xs text-slate-400">
                            {{ date('d/m/Y H:i', strtotime($ver->created_at)) }}
                            · {{ $ver->criado_por_nome ?? 'Sistema' }}
                        </p>
                        @if($ver->alergias) <p><span class="text-xs text-slate-400">Alergias:</span> {{ $ver->alergias }}</p> @endif
                        @if($ver->medicamentos) <p><span class="text-xs text-slate-400">Medicamentos:</span> {{ $ver->medicamentos }}</p> @endif
                        @if($ver->observacoes) <p><span class="text-xs text-slate-400">Obs.:</span> {{ $ver->observacoes }}</p> @endif
                    </div>
                    @endif
                    @endforeach
                    {{-- Versão original --}}
                    <div class="px-4 py-3 bg-slate-50 text-sm space-y-1">
                        <p class="text-xs text-slate-400">
                            {{ date('d/m/Y H:i', strtotime($root->created_at)) }}
                            · {{ $root->criado_por_nome ?? 'Sistema' }}
                            <span class="text-slate-300"> (original)</span>
                        </p>
                        @if($root->alergias) <p><span class="text-xs text-slate-400">Alergias:</span> {{ $root->alergias }}</p> @endif
                        @if($root->medicamentos) <p><span class="text-xs text-slate-400">Medicamentos:</span> {{ $root->medicamentos }}</p> @endif
                        @if($root->observacoes) <p><span class="text-xs text-slate-400">Obs.:</span> {{ $root->observacoes }}</p> @endif
                    </div>
                </div>
            </details>
            @endif
        </div>
        @empty
        <p class="text-sm text-slate-400 py-4">Nenhuma evolução clínica registrada.</p>
        @endforelse
    </div>
    @endif

    {{-- Modal: Nova Evolução --}}
    @if($podeEvolucao)
    <dialog id="modal-nova-evolucao" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-neutral-800">Nova Evolução Clínica</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" action="/pacientes/{{ $paciente->id }}/evolucao" class="space-y-3">
                {!! csrf_field() !!}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo Sanguíneo</label>
                        <select name="tipo_sanguineo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300">
                            <option value="">—</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $ts)
                            <option value="{{ $ts }}">{{ $ts }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Documento vinculado</label>
                        <select name="documento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300">
                            <option value="">—</option>
                            @foreach($documentos as $doc)
                            <option value="{{ $doc->id }}">{{ $doc->nome_original ?? $doc->tipo }} · {{ date('d/m/Y', strtotime($doc->data_upload)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Alergias</label>
                    <textarea name="alergias" rows="2" placeholder="Alergias conhecidas..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Medicamentos em uso</label>
                    <textarea name="medicamentos" rows="2" placeholder="Medicamentos em uso contínuo..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300"></textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Observações clínicas</label>
                    <textarea name="observacoes" rows="3" placeholder="Queixas, diagnósticos, conduta, encaminhamentos..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300"></textarea>
                </div>
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="this.closest('dialog').close()"
                        class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg">Registrar</button>
                </div>
            </form>
        </div>
    </dialog>

    {{-- Modais: Editar Evolução --}}
    @foreach($evolucoes as $evo)
    @php $cur = $evo['current']; $root = $evo['root']; @endphp
    <dialog id="modal-editar-evolucao-{{ $root->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-neutral-800">Editar Evolução</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <p class="text-xs text-slate-400 mb-4">Original: {{ date('d/m/Y H:i', strtotime($root->created_at)) }} · {{ $root->criado_por_nome ?? 'Sistema' }}. Editar cria uma nova versão sem apagar o histórico.</p>
            <form method="POST" action="/evolucoes/{{ $cur->id }}/editar" class="space-y-3">
                {!! csrf_field() !!}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo Sanguíneo</label>
                        <select name="tipo_sanguineo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300">
                            <option value="">—</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $ts)
                            <option value="{{ $ts }}" {{ $cur->tipo_sanguineo === $ts ? 'selected' : '' }}>{{ $ts }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Documento vinculado</label>
                        <select name="documento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-teal-300">
                            <option value="">—</option>
                            @foreach($documentos as $doc)
                            <option value="{{ $doc->id }}" {{ (int)$cur->documento_id === (int)$doc->id ? 'selected' : '' }}>{{ $doc->nome_original ?? $doc->tipo }} · {{ date('d/m/Y', strtotime($doc->data_upload)) }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Alergias</label>
                    <textarea name="alergias" rows="2"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300">{{ $cur->alergias }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Medicamentos em uso</label>
                    <textarea name="medicamentos" rows="2"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300">{{ $cur->medicamentos }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Observações clínicas</label>
                    <textarea name="observacoes" rows="3"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-teal-300">{{ $cur->observacoes }}</textarea>
                </div>
                <div class="flex justify-end gap-3 pt-1">
                    <button type="button" onclick="this.closest('dialog').close()"
                        class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-teal-600 hover:bg-teal-700 rounded-lg">Salvar versão</button>
                </div>
            </form>
        </div>
    </dialog>
    @endforeach
    @endif

    {{-- Histórico de Alterações no Prontuário (gestor e médico) --}}
    @if($podeClinicos && !empty($historico))
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 print:hidden">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
            </svg>
            Histórico de Alterações
            <span class="text-xs font-normal text-slate-400 ml-1">— log de auditoria · restrito a profissionais</span>
        </h2>
        <div class="space-y-0 divide-y divide-slate-50">
            @foreach($historico as $log)
            @php
                $acaoLabel = match($log->acao) {
                    'ACESSO_PRONTUARIO'        => ['Prontuário acessado',            'text-slate-400',  '👁'],
                    'ALTERACAO_DADOS'          => ['Dados pessoais alterados',        'text-blue-600',   '✏️'],
                    'ALTERACAO_DADOS_CLINICOS' => ['Dados clínicos atualizados',      'text-red-600',    '🩺'],
                    'VERIFICACAO_IDENTIDADE'   => ['Identidade verificada',           'text-green-600',  '✅'],
                    'DOWNLOAD_DOCUMENTO'       => ['Documento acessado',              'text-slate-500',  '📄'],
                    'CONSULTA_REALIZADA'       => ['Consulta registrada como realizada', 'text-teal-600','✔'],
                    'ALTERACAO_CONSULTA'       => ['Consulta atualizada',             'text-blue-500',   '📅'],
                    default                    => [$log->acao,                        'text-slate-500',  '•'],
                };
                $roleLabel = match($log->responsavel_role ?? '') {
                    'gestor'   => 'Gestor',
                    'medico'   => 'Médico',
                    'paciente' => 'Paciente',
                    default    => 'Sistema',
                };
            @endphp
            <div class="flex items-start gap-3 py-2.5">
                <span class="text-base leading-none mt-0.5 shrink-0">{{ $acaoLabel[2] }}</span>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-medium {{ $acaoLabel[1] }}">{{ $acaoLabel[0] }}</p>
                    @if($log->detalhes)
                    <p class="text-xs text-slate-500 mt-0.5 truncate" title="{{ $log->detalhes }}">{{ $log->detalhes }}</p>
                    @endif
                    <p class="text-xs text-slate-400 mt-0.5">
                        {{ $log->responsavel ?? 'Desconhecido' }}
                        <span class="text-slate-300 mx-1">·</span>
                        {{ $roleLabel }}
                    </p>
                </div>
                <time class="text-xs text-slate-400 shrink-0 whitespace-nowrap">
                    {{ date('d/m/Y H:i', strtotime($log->created_at)) }}
                </time>
            </div>
            @endforeach
        </div>
    </div>
    @endif

</div>

{{-- Modal: Editar Dados Pessoais (paciente + gestor) --}}
@if($podeEditar)
<dialog id="modal-edit-paciente" class="rounded-2xl shadow-xl p-0 w-full max-w-lg">
    <div class="p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Dados Pessoais</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="/pacientes/{{ $paciente->id }}/update" class="space-y-4">
            {!! csrf_field() !!}

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome completo *</label>
                    <input type="text" name="nome" value="{{ $paciente->nome }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                    @if($paciente->cpf)
                    <p class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-100 text-sm text-slate-500 font-mono">{{ $paciente->cpf }} <span class="text-slate-300 text-xs ml-1">— imutável</span></p>
                    @else
                    <input type="text" name="cpf" value="" placeholder="000.000.000-00"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 cpf-mask">
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Cartão SUS</label>
                    <input type="text" name="cartao_sus" value="{{ $paciente->cartao_sus }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">RG</label>
                    @if($paciente->rg)
                    <p class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-100 text-sm text-slate-500 font-mono">{{ $paciente->rg }} <span class="text-slate-300 text-xs ml-1">— imutável</span></p>
                    @else
                    <input type="text" name="rg" value="" placeholder="00.000.000-0"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 font-mono">
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Órgão expedidor</label>
                        <input type="text" name="rg_orgao" value="{{ $paciente->rg_orgao }}" placeholder="SSP"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">UF</label>
                        <input type="text" name="rg_uf" value="{{ $paciente->rg_uf ?? 'SP' }}" placeholder="SP" maxlength="2"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Data de Nascimento</label>
                    @if($paciente->data_nascimento)
                    <p class="px-3 py-2 rounded-lg bg-slate-50 border border-slate-100 text-sm text-slate-500">{{ date('d/m/Y', strtotime($paciente->data_nascimento)) }} <span class="text-slate-300 text-xs ml-1">— imutável</span></p>
                    @else
                    <input type="date" name="data_nascimento" value=""
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Sexo</label>
                    <select name="sexo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        <option value="">—</option>
                        <option value="M" {{ $paciente->sexo === 'M' ? 'selected' : '' }}>Masculino</option>
                        <option value="F" {{ $paciente->sexo === 'F' ? 'selected' : '' }}>Feminino</option>
                        <option value="O" {{ $paciente->sexo === 'O' ? 'selected' : '' }}>Outro</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                    <input type="text" name="telefone" value="{{ $paciente->telefone }}" placeholder="(15) 99999-9999"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Plano de Saúde</label>
                    <input type="text" name="plano_saude" value="{{ $paciente->plano_saude }}" placeholder="Ex: Unimed, SUS..."
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
            </div>

            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider pt-1">Endereço</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div class="col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Logradouro</label>
                    <input type="text" name="logradouro" value="{{ $paciente->logradouro }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                    <input type="text" name="numero" value="{{ $paciente->numero }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Complemento</label>
                    <input type="text" name="complemento" value="{{ $paciente->complemento }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                    <input type="text" name="bairro" value="{{ $paciente->bairro }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                    <input type="text" name="cep" value="{{ $paciente->cep }}" placeholder="00000-000"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Município</label>
                    <input type="text" name="municipio" value="{{ $paciente->municipio ?? 'Itapetininga' }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
            </div>

            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider pt-1">Contato de Emergência</p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome</label>
                    <input type="text" name="nome_emergencia" value="{{ $paciente->nome_emergencia }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                    <input type="text" name="telefone_emergencia" value="{{ $paciente->telefone_emergencia }}"
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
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

{{-- Modal: Verificar Identidade (médico + gestor) --}}
@if($podeVerificar && !$identidadeVerificada)
<dialog id="modal-verificar-identidade" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800 flex items-center gap-2">
                <svg class="size-5 text-amber-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z" />
                </svg>
                Confirmar Verificação de Identidade
            </h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 mb-4 text-sm text-amber-800">
            <p class="font-medium mb-1">Antes de confirmar, verifique:</p>
            <ul class="list-disc list-inside space-y-1 text-xs">
                <li>O documento físico (RG, CNH ou outro) corresponde ao paciente</li>
                <li>O nome e CPF conferem com os dados cadastrados</li>
                <li>O documento está dentro da validade (se aplicável)</li>
            </ul>
        </div>
        <div class="text-sm text-slate-600 mb-4 space-y-1">
            <p><span class="text-slate-400">Paciente:</span> <strong>{{ $paciente->nome }}</strong></p>
            @if($paciente->cpf)<p><span class="text-slate-400">CPF:</span> {{ \App\Controllers\AppController::mascarCpf($paciente->cpf) }}</p>@endif
            @if($paciente->rg)<p><span class="text-slate-400">RG:</span> {{ $paciente->rg }}{{ $paciente->rg_orgao ? ' / ' . $paciente->rg_orgao . ($paciente->rg_uf ? '-' . $paciente->rg_uf : '') : '' }}</p>@endif
        </div>
        <p class="text-xs text-slate-400 mb-4">Esta ação é registrada em log de auditoria com data/hora e identificação do profissional responsável.</p>
        <form method="POST" action="/pacientes/{{ $paciente->id }}/verificar-identidade">
            {!! csrf_field() !!}
            <div class="flex justify-end gap-3">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-amber-500 hover:bg-amber-600 rounded-lg">
                    Confirmar — identidade verificada
                </button>
            </div>
        </form>
    </div>
</dialog>
@endif

{{-- Modal: Enviar Documento --}}
<dialog id="modal-doc-upload" class="rounded-2xl shadow-xl p-0 w-full max-w-md">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Enviar Documento</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="/documentos/store" enctype="multipart/form-data" class="space-y-3">
            {!! csrf_field() !!}
            <input type="hidden" name="paciente_id" value="{{ $paciente->id }}">
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Tipo de Documento</label>
                <select name="tipo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    @foreach(['Identidade','Exame','Receita','Laudo','Atestado','Encaminhamento','Outro'] as $tipo)
                    <option value="{{ $tipo }}">{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Estabelecimento</label>
                <select name="estabelecimento_id" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <option value="">— Nenhum —</option>
                    @foreach($estabelecimentosLista as $e)
                    <option value="{{ $e->id }}">{{ $e->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Descrição</label>
                <textarea name="descricao" rows="2" placeholder="Ex: Resultado de hemograma..."
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"></textarea>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Arquivo (PDF, JPG, PNG)</label>
                <input type="file" name="arquivo" accept=".pdf,.jpg,.jpeg,.png"
                    class="w-full text-sm text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100">
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Enviar</button>
            </div>
        </form>
    </div>
</dialog>

<script>
function toggleCpfShow() {
    const masked = document.getElementById('cpf-show-masked');
    const full   = document.getElementById('cpf-show-full');
    if (!masked || !full) return;
    const showing = !full.classList.contains('hidden');
    masked.classList.toggle('hidden', !showing);
    full.classList.toggle('hidden', showing);
}
function mascaraCpf(v) {
    v = v.replace(/\D/g, '').substring(0, 11);
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d)/, '$1.$2');
    v = v.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    return v;
}
document.querySelectorAll('.cpf-mask').forEach(el => {
    el.addEventListener('input', function() { this.value = mascaraCpf(this.value); });
});
</script>

@endsection
