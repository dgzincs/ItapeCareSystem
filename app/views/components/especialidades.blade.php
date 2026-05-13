@section('title', 'Especialidades')
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    @php $role = ($sessionRole ?? null); @endphp

    {{-- Header --}}
    <div class="flex items-start justify-between gap-4 flex-wrap">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-neutral-900 tracking-tight">Especialidades</h1>
            <p class="text-sm text-slate-400 mt-0.5">Itapetininga · Onde cada especialidade é oferecida</p>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <form method="GET" action="/especialidades" class="flex items-center gap-2">
                <input type="text" name="busca" value="{{ $busca }}" placeholder="Buscar especialidade..."
                    class="px-4 py-2 rounded-lg border border-slate-200 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 w-full sm:w-52">
                <button type="submit"
                    class="px-4 py-2 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                    Buscar
                </button>
                @if($busca)
                <a href="/especialidades" class="px-3 py-2 text-sm text-slate-500 hover:bg-slate-100 rounded-lg transition-colors">Limpar</a>
                @endif
            </form>
            @if($role === 'gestor')
            <button onclick="document.getElementById('modal-create-esp').showModal()"
                class="px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-lg transition-colors">
                + Nova Especialidade
            </button>
            @endif
        </div>
    </div>

    {{-- Cards de especialidades --}}
    @forelse($especialidades as $esp)
    @php
        $estabelecimentosEsp = array_filter((array)$detalhes, fn($d) => $d->especialidade === $esp->nome);
    @endphp
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        {{-- Cabeçalho da especialidade --}}
        <div class="flex items-start justify-between mb-4">
            <div>
                <h2 class="text-base font-semibold text-neutral-800">{{ $esp->nome }}</h2>
                <p class="text-xs text-slate-400 mt-0.5">
                    {{ $esp->total_estabelecimentos }} {{ $esp->total_estabelecimentos == 1 ? 'unidade' : 'unidades' }} ·
                    {{ $esp->total_profissionais }} {{ $esp->total_profissionais == 1 ? 'profissional' : 'profissionais' }} ativos
                </p>
            </div>
            <div class="flex items-center gap-2">
                <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-sky-50 text-sky-700">{{ $esp->total_estabelecimentos }} unid.</span>
                @if($role === 'gestor')
                <button onclick="document.getElementById('modal-edit-esp-{{ $esp->id }}').showModal()"
                    class="text-xs text-slate-400 hover:text-slate-600 px-2 py-1 rounded hover:bg-slate-100 transition-colors">Editar</button>
                <button onclick="document.getElementById('modal-del-esp-{{ $esp->id }}').showModal()"
                    class="text-xs text-red-400 hover:text-red-600 px-2 py-1 rounded hover:bg-red-50 transition-colors">Excluir</button>
                @endif
            </div>
        </div>

        {{-- Estabelecimentos que oferecem esta especialidade --}}
        @if(count($estabelecimentosEsp) > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            @foreach($estabelecimentosEsp as $d)
            <a href="/establishments/{{ $d->estabelecimento_id }}"
                class="block border border-slate-100 rounded-xl p-4 hover:border-[#1594df]/30 hover:bg-sky-50/30 transition-colors group">
                <div class="flex items-start justify-between gap-2">
                    <p class="text-sm font-medium text-neutral-800 group-hover:text-[#1594df] leading-snug">{{ $d->estabelecimento }}</p>
                    @if($d->profissionais > 0)
                    <span class="shrink-0 text-[10px] font-bold text-white bg-[#1594df] rounded-full px-1.5 py-0.5">
                        {{ $d->profissionais }} méd.
                    </span>
                    @else
                    <span class="shrink-0 text-[10px] font-medium text-slate-400 bg-slate-100 rounded-full px-1.5 py-0.5">
                        sem médico
                    </span>
                    @endif
                </div>
                @if($d->bairro)
                <p class="text-xs text-slate-400 mt-0.5">{{ $d->bairro }}</p>
                @endif
                @if($d->horario_funcionamento)
                <div class="mt-2 flex items-start gap-1.5">
                    <svg class="size-3.5 text-slate-300 mt-0.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p class="text-xs text-slate-400 leading-snug line-clamp-2">{{ $d->horario_funcionamento }}</p>
                </div>
                @endif
                @if($d->telefone)
                <p class="text-xs text-slate-400 mt-1">{{ $d->telefone }}</p>
                @endif
            </a>
            @endforeach
        </div>
        @else
        <p class="text-xs text-slate-400">Nenhuma unidade vinculada a esta especialidade ainda. Edite um estabelecimento para vincular.</p>
        @endif
    </div>

    @if($role === 'gestor')
    {{-- Modal editar especialidade --}}
    <dialog id="modal-edit-esp-{{ $esp->id }}" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
        <div class="p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-base font-semibold text-neutral-800">Editar Especialidade</h3>
                <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
            </div>
            <form method="POST" action="/especialidades/{{ $esp->id }}/update" class="space-y-3">
            {!! csrf_field() !!}
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                    <input type="text" name="nome" value="{{ $esp->nome }}" required
                        class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                    <p class="text-[10px] text-slate-400 mt-1">Renomear também atualiza os profissionais e consultas vinculados.</p>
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

    {{-- Modal deletar especialidade --}}
    <dialog id="modal-del-esp-{{ $esp->id }}" class="rounded-xl shadow-xl p-6 max-w-xs w-full">
        <p class="text-sm font-medium text-neutral-800 mb-1">Confirmar exclusão?</p>
        <p class="text-xs text-slate-400 mb-4">{{ $esp->nome }} · {{ $esp->total_profissionais }} profissional(is) vinculado(s)</p>
        <div class="flex justify-end gap-3">
            <button type="button" onclick="this.closest('dialog').close()"
                class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
            <form method="POST" action="/especialidades/{{ $esp->id }}/delete">
            {!! csrf_field() !!}
                <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
            </form>
        </div>
    </dialog>
    @endif

    @empty
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-12 text-center">
        <p class="text-slate-400 text-sm">
            @if($busca)
            Nenhuma especialidade encontrada para "<strong>{{ $busca }}</strong>".
            @else
            Nenhuma especialidade cadastrada ainda.
            @endif
        </p>
        @if($busca)
        <a href="/especialidades" class="mt-3 inline-block text-sm text-[#1594df] hover:underline">Ver todas as especialidades</a>
        @endif
    </div>
    @endforelse

</div>

{{-- Modal criar especialidade (gestor) --}}
@if(($sessionRole ?? null) === 'gestor')
<dialog id="modal-create-esp" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-semibold text-neutral-800">Nova Especialidade</h3>
            <button type="button" onclick="this.closest('dialog').close()" class="text-slate-400 hover:text-slate-600 text-xl leading-none">&times;</button>
        </div>
        <form method="POST" action="/especialidades/store" class="space-y-3">
            {!! csrf_field() !!}
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nome *</label>
                <input type="text" name="nome" required placeholder="Ex: Cardiologia"
                    class="w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30">
                <p class="text-[10px] text-slate-400 mt-1">Após criar, vincule a especialidade aos estabelecimentos na edição de cada unidade.</p>
            </div>
            <div class="flex justify-end gap-3 pt-2">
                <button type="button" onclick="this.closest('dialog').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-[#1594df] hover:bg-[#1280c4] rounded-lg">Criar</button>
            </div>
        </form>
    </div>
</dialog>
@endif

@endsection
