@section('title', 'Pacientes')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Pacientes</h1>
            @if(($role ?? null) === 'medico')
            <p class="text-sm text-slate-400 mt-0.5">Exibindo apenas pacientes com consultas vinculadas a você</p>
            @else
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Cadastro de pacientes · Acesso restrito</p>
            @endif
        </div>
    </div>

    {{-- Busca --}}
    <form method="GET" action="/pacientes" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="grid grid-cols-1 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-500 mb-1.5">Buscar paciente</label>
                <div class="flex gap-3">
                    <input type="text" name="busca" value="{{ $busca }}"
                        placeholder="Nome{{ ($role ?? null) === 'gestor' ? ', CPF ou cartão SUS' : '' }}..."
                        class="flex-1 px-3 py-2.5 rounded-lg border border-slate-200 text-sm placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df] bg-white"/>
                    <button type="submit" class="px-5 py-2.5 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors shrink-0">Buscar</button>
                    @if($busca)
                    <a href="/pacientes" class="px-4 py-2.5 border border-slate-200 text-slate-600 text-sm rounded-lg hover:bg-slate-50 transition-colors shrink-0">Limpar</a>
                    @endif
                </div>
            </div>
        </div>
    </form>

    {{-- Tabela --}}
    <section class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-base font-semibold text-neutral-800">Lista de Pacientes</h2>
            <span class="text-xs text-slate-400">{{ $total }} resultado(s)</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-3 font-semibold">Nome</th>
                        <th class="px-4 py-3 font-semibold">CPF</th>
                        <th class="px-4 py-3 font-semibold">Cartão SUS</th>
                        <th class="px-4 py-3 font-semibold">Nasc.</th>
                        <th class="px-4 py-3 font-semibold">Tipo Sang.</th>
                        <th class="px-4 py-3 font-semibold">Bairro</th>
                        <th class="px-4 py-3 font-semibold">Última Consulta</th>
                        <th class="px-4 py-3 font-semibold">Ações</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pacientes as $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-3 font-medium text-neutral-800">
                            <a href="/pacientes/{{ $p->id }}" class="hover:text-[#1594df] hover:underline">{{ $p->nome }}</a>
                        </td>
                        {{-- CPF mascarado, gestor pode revelar --}}
                        <td class="px-4 py-3 font-mono text-xs text-slate-500">
                            <span class="cpf-masked">{{ \App\Controllers\AppController::mascarCpf($p->cpf) }}</span>
                            @if(($sessionRole ?? null) === 'gestor' && $p->cpf)
                            <span class="cpf-full hidden font-mono">{{ $p->cpf }}</span>
                            <button type="button" onclick="toggleDado(this)" data-target="cpf"
                                class="ml-1 text-slate-300 hover:text-slate-500 transition-colors" title="Revelar CPF">
                                <svg class="inline size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            </button>
                            @endif
                        </td>
                        {{-- Cartão SUS mascarado --}}
                        <td class="px-4 py-3 font-mono text-xs text-[#1594df]">
                            <span class="sus-masked">{{ \App\Controllers\AppController::mascarSus($p->cartao_sus) }}</span>
                            @if(($sessionRole ?? null) === 'gestor' && $p->cartao_sus)
                            <span class="sus-full hidden font-mono">{{ $p->cartao_sus }}</span>
                            <button type="button" onclick="toggleDado(this)" data-target="sus"
                                class="ml-1 text-slate-300 hover:text-slate-500 transition-colors" title="Revelar SUS">
                                <svg class="inline size-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/></svg>
                            </button>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">
                            {{ $p->data_nascimento ? date('d/m/Y', strtotime($p->data_nascimento)) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-xs">
                            @if($p->tipo_sanguineo)
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-50 text-red-700">{{ $p->tipo_sanguineo }}</span>
                            @else
                            <span class="text-slate-400">—</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-xs text-slate-500">{{ $p->bairro ?? '—' }}</td>
                        <td class="px-4 py-3 text-xs text-slate-400">
                            {{ $p->ultima_consulta ? date('d/m/Y', strtotime($p->ultima_consulta)) : '—' }}
                        </td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-1">
                                <a href="/pacientes/{{ $p->id }}" title="Ver prontuário"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-[#1594df] hover:bg-sky-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.641 0-8.573-3.007-9.963-7.178Z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                    </svg>
                                </a>
                                @if(($role ?? null) === 'gestor')
                                <button onclick="document.getElementById('modal-edit-pac-{{ $p->id }}').showModal()" title="Editar paciente"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-slate-500 hover:bg-slate-100 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125"/>
                                    </svg>
                                </button>
                                <button onclick="document.getElementById('modal-del-pac-{{ $p->id }}').showModal()" title="Excluir paciente"
                                    class="inline-flex items-center justify-center w-7 h-7 rounded-lg text-red-400 hover:bg-red-50 transition-colors">
                                    <svg class="size-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>

                    {{-- Edit Modal --}}
                    <dialog id="modal-edit-pac-{{ $p->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-2xl">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-semibold text-neutral-800">Editar Paciente</h3>
                                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
                            </div>
                            <form method="POST" action="/pacientes/{{ $p->id }}/update" class="space-y-4">
            {!! csrf_field() !!}

                                {{-- Identificação --}}
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Identificação</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="col-span-2">
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Nome completo *</label>
                                            <input type="text" name="nome" value="{{ $p->nome }}" required
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                                            @if($p->cpf)
                                            <p class="px-3 py-2 rounded-lg border border-slate-100 bg-slate-50 text-sm text-slate-500 font-mono">{{ $p->cpf }}</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">Imutável após preenchimento.</p>
                                            @else
                                            <input type="text" name="cpf" value=""
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @endif
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Cartão SUS</label>
                                            <input type="text" name="cartao_sus" value="{{ $p->cartao_sus }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Nascimento</label>
                                            @if($p->data_nascimento)
                                            <p class="px-3 py-2 rounded-lg border border-slate-100 bg-slate-50 text-sm text-slate-500">{{ date('d/m/Y', strtotime($p->data_nascimento)) }}</p>
                                            <p class="text-[10px] text-slate-400 mt-0.5">Imutável após preenchimento.</p>
                                            @else
                                            <input type="date" name="data_nascimento" value=""
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                            @endif
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Sexo</label>
                                            <select name="sexo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                                <option value="">—</option>
                                                <option value="M" {{ $p->sexo === 'M' ? 'selected' : '' }}>Masculino</option>
                                                <option value="F" {{ $p->sexo === 'F' ? 'selected' : '' }}>Feminino</option>
                                                <option value="O" {{ $p->sexo === 'O' ? 'selected' : '' }}>Outro</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Tipo Sanguíneo</label>
                                            <select name="tipo_sanguineo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                                <option value="">—</option>
                                                @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $ts)
                                                <option value="{{ $ts }}" {{ $p->tipo_sanguineo === $ts ? 'selected' : '' }}>{{ $ts }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                                            <input type="text" name="telefone" value="{{ $p->telefone }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Plano de Saúde</label>
                                            <input type="text" name="plano_saude" value="{{ $p->plano_saude }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                    </div>
                                </div>

                                {{-- Endereço --}}
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Endereço</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div class="col-span-2">
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Logradouro</label>
                                            <input type="text" name="logradouro" value="{{ $p->logradouro }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                                            <input type="text" name="numero" value="{{ $p->numero }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Complemento</label>
                                            <input type="text" name="complemento" value="{{ $p->complemento }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                                            <input type="text" name="bairro" value="{{ $p->bairro }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                                            <input type="text" name="cep" value="{{ $p->cep }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Município</label>
                                            <input type="text" name="municipio" value="{{ $p->municipio ?? 'ITAPETININGA' }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">UF</label>
                                            <input type="text" name="uf" value="{{ $p->uf ?? 'SP' }}" maxlength="2"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                    </div>
                                </div>

                                {{-- Clínico --}}
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Informações Clínicas</p>
                                    <div class="space-y-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Alergias</label>
                                            <textarea name="alergias" rows="2"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">{{ $p->alergias }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Medicamentos em uso</label>
                                            <textarea name="medicamentos_uso" rows="2"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">{{ $p->medicamentos_uso }}</textarea>
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Observações</label>
                                            <textarea name="observacoes" rows="2"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">{{ $p->observacoes }}</textarea>
                                        </div>
                                    </div>
                                </div>

                                {{-- Emergência --}}
                                <div>
                                    <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contato de Emergência</p>
                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Nome</label>
                                            <input type="text" name="nome_emergencia" value="{{ $p->nome_emergencia }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                                            <input type="text" name="telefone_emergencia" value="{{ $p->telefone_emergencia }}"
                                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                                        </div>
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

                    {{-- Delete Modal --}}
                    <dialog id="modal-del-pac-{{ $p->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
                        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
                        <p class="text-xs text-slate-400 mb-4">{{ $p->nome }}</p>
                        <div class="flex justify-end gap-3">
                            <button type="button" onclick="this.closest('dialog').close()"
                                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                            <form method="POST" action="/pacientes/{{ $p->id }}/delete">
            {!! csrf_field() !!}
                                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
                            </form>
                        </div>
                    </dialog>

                    @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-slate-400 text-sm">Nenhum paciente encontrado.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @include('components.pagination', ['page' => $page, 'totalPages' => $totalPages, 'total' => $total])
    </section>

</div>

{{-- (create modal removed — pacientes se auto-cadastram em /auth/register) --}}
@if(false)
<dialog id="modal-create-pac">
        <form>


            {{-- Identificação --}}
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Identificação</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nome completo *</label>
                        <input type="text" name="nome" required placeholder="Nome completo"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">CPF</label>
                        <div class="relative">
                            <input type="text" name="cpf" id="pac-cpf-new" placeholder="000.000.000-00"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                            <span id="pac-cpf-badge" class="absolute right-2 top-1/2 -translate-y-1/2 text-xs font-medium hidden"></span>
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Cartão SUS</label>
                        <input type="text" name="cartao_sus"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">RG</label>
                        <input type="text" name="rg" placeholder="00.000.000-0"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 font-mono">
                    </div>
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">Órgão expedidor</label>
                            <input type="text" name="rg_orgao" placeholder="SSP"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-600 mb-1">UF emissão</label>
                            <input type="text" name="rg_uf" value="SP" maxlength="2"
                                class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                        </div>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">
                            Foto/Scan do RG
                            <span class="text-slate-400 font-normal ml-1">— JPG, PNG ou PDF (opcional)</span>
                        </label>
                        <input type="file" name="doc_identidade" accept=".pdf,.jpg,.jpeg,.png"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-amber-50 file:text-amber-700 hover:file:bg-amber-100">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nascimento</label>
                        <input type="date" name="data_nascimento"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Sexo</label>
                        <select name="sexo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                            <option value="">—</option>
                            <option value="M">Masculino</option>
                            <option value="F">Feminino</option>
                            <option value="O">Outro</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Tipo Sanguíneo</label>
                        <select name="tipo_sanguineo" class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                            <option value="">—</option>
                            @foreach(['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $ts)
                            <option value="{{ $ts }}">{{ $ts }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                        <input type="text" name="telefone" placeholder="(15) 99999-9999"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Plano de Saúde</label>
                        <input type="text" name="plano_saude" placeholder="Ex: Unimed"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                </div>
            </div>

            {{-- Endereço com CEP --}}
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Endereço</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                        <div class="flex gap-2">
                            <input type="text" id="pac-cep" name="cep" placeholder="00000-000" maxlength="9"
                                class="flex-1 px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                            <button type="button" id="btn-pac-cep"
                                class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-medium rounded-lg transition-colors whitespace-nowrap">
                                Buscar CEP
                            </button>
                        </div>
                        <p id="pac-cep-status" class="text-xs mt-1 hidden"></p>
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Logradouro</label>
                        <input type="text" id="pac-logradouro" name="logradouro"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                        <input type="text" name="numero"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Complemento</label>
                        <input type="text" name="complemento"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                        <input type="text" id="pac-bairro" name="bairro"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Município</label>
                        <input type="text" id="pac-municipio" name="municipio" value="ITAPETININGA"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">UF</label>
                        <input type="text" id="pac-uf" name="uf" value="SP" maxlength="2"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                </div>
            </div>

            {{-- Clínico --}}
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Informações Clínicas</p>
                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Alergias</label>
                        <textarea name="alergias" rows="2" placeholder="Ex: Penicilina, Dipirona..."
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Medicamentos em uso</label>
                        <textarea name="medicamentos_uso" rows="2" placeholder="Ex: Metformina 500mg..."
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"></textarea>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Observações</label>
                        <textarea name="observacoes" rows="2"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30"></textarea>
                    </div>
                </div>
            </div>

            {{-- Emergência --}}
            <div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-2">Contato de Emergência</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nome</label>
                        <input type="text" name="nome_emergencia"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Telefone</label>
                        <input type="text" name="telefone_emergencia"
                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    </div>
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

<script>
    // CEP lookup para cadastro de paciente
    function formatCep(v) { return v.replace(/\D/g,'').replace(/^(\d{5})(\d)/,'$1-$2').substring(0,9); }
    var pacCepInput = document.getElementById('pac-cep');
    if (pacCepInput) {
        pacCepInput.addEventListener('input', function() { this.value = formatCep(this.value); });
        document.getElementById('btn-pac-cep').addEventListener('click', function() {
            var cep = pacCepInput.value.replace(/\D/g,'');
            var status = document.getElementById('pac-cep-status');
            if (cep.length !== 8) {
                status.textContent = 'CEP inválido.';
                status.className = 'text-xs mt-1 text-red-500';
                status.classList.remove('hidden');
                return;
            }
            status.textContent = 'Buscando...';
            status.className = 'text-xs mt-1 text-slate-400';
            status.classList.remove('hidden');
            fetch('https://viacep.com.br/ws/' + cep + '/json/')
                .then(r => r.json()).then(d => {
                    if (d.erro) { status.textContent = 'CEP não encontrado.'; status.className = 'text-xs mt-1 text-red-500'; return; }
                    if (d.logradouro) document.getElementById('pac-logradouro').value = d.logradouro;
                    if (d.bairro)     document.getElementById('pac-bairro').value     = d.bairro.toUpperCase();
                    if (d.localidade) document.getElementById('pac-municipio').value  = d.localidade.toUpperCase();
                    if (d.uf)         document.getElementById('pac-uf').value          = d.uf.toUpperCase();
                    status.textContent = 'Endereço preenchido.';
                    status.className = 'text-xs mt-1 text-green-600';
                }).catch(() => { status.textContent = 'Erro ao buscar CEP.'; status.className = 'text-xs mt-1 text-red-500'; });
        });
    }
</script>

<script>
// Validação do dígito verificador do CPF (algoritmo oficial)
function validarCpf(cpf) {
    cpf = cpf.replace(/\D/g, '');
    if (cpf.length !== 11 || /^(\d)\1{10}$/.test(cpf)) return false;
    var soma = 0, resto;
    for (var i = 1; i <= 9; i++) soma += parseInt(cpf[i-1]) * (11 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf[9])) return false;
    soma = 0;
    for (var i = 1; i <= 10; i++) soma += parseInt(cpf[i-1]) * (12 - i);
    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    return resto === parseInt(cpf[10]);
}

var cpfNewInput = document.getElementById('pac-cpf-new');
var cpfBadge    = document.getElementById('pac-cpf-badge');
if (cpfNewInput && cpfBadge) {
    cpfNewInput.addEventListener('input', function() {
        var digits = this.value.replace(/\D/g, '');
        if (digits.length === 11) {
            var ok = validarCpf(digits);
            cpfBadge.textContent = ok ? '✓ Válido' : '✗ Inválido';
            cpfBadge.className = 'absolute right-2 top-1/2 -translate-y-1/2 text-xs font-medium ' + (ok ? 'text-green-600' : 'text-red-500');
            cpfBadge.classList.remove('hidden');
        } else {
            cpfBadge.classList.add('hidden');
        }
    });
}
</script>

<script>
// Revelar/ocultar CPF e Cartão SUS na tabela (apenas gestor)
function toggleDado(btn) {
    const td = btn.closest('td');
    const target = btn.dataset.target; // 'cpf' ou 'sus'
    const masked = td.querySelector('.' + target + '-masked');
    const full   = td.querySelector('.' + target + '-full');
    if (!masked || !full) return;
    const showing = !full.classList.contains('hidden');
    masked.classList.toggle('hidden', !showing);
    full.classList.toggle('hidden', showing);
}
</script>

@endsection
