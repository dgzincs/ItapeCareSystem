@section('title', $estabelecimento->nome)
@extends('layouts.app')
@section('content')
<div class="space-y-6 p-4 pt-14 md:pt-4 md:p-8 h-full overflow-auto">

    {{-- Header --}}
    <div class="flex items-start gap-4">
        <a href="/establishments" class="mt-1 p-1.5 rounded-lg hover:bg-slate-100 text-slate-400 hover:text-slate-600 transition-colors">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
        </a>
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-neutral-900 tracking-tight leading-tight">{{ $estabelecimento->nome }}</h1>
            <div class="flex items-center gap-3 mt-1.5 flex-wrap">
                <span class="text-sm text-slate-400 font-mono">CNES {{ $estabelecimento->cnes }}</span>
                @if($estabelecimento->tipo_estabelecimento)
                <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-blue-50 text-blue-700">{{ $estabelecimento->tipo_estabelecimento }}</span>
                @endif
                <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $estabelecimento->gestao === 'MUNICIPAL' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
                    {{ ucfirst(strtolower($estabelecimento->gestao)) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Informações + Horário --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Endereço --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                </svg>
                Endereço
            </h2>
            <div class="space-y-2 text-sm text-slate-600">
                @if($estabelecimento->logradouro)
                <p>{{ $estabelecimento->logradouro }}{{ $estabelecimento->numero ? ', ' . $estabelecimento->numero : '' }}{{ $estabelecimento->complemento ? ' – ' . $estabelecimento->complemento : '' }}</p>
                @endif
                @if($estabelecimento->bairro)
                <p class="text-slate-500">{{ $estabelecimento->bairro }}</p>
                @endif
                <p class="text-slate-500">{{ $estabelecimento->municipio ?? 'Itapetininga' }}{{ $estabelecimento->uf ? ' – ' . $estabelecimento->uf : '' }}{{ $estabelecimento->cep ? '  ·  CEP ' . $estabelecimento->cep : '' }}</p>
                @if($estabelecimento->telefone)
                <p class="mt-3 flex items-center gap-1.5 text-slate-700">
                    <svg class="size-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z" />
                    </svg>
                    {{ $estabelecimento->telefone }}
                </p>
                @endif
            </div>
        </div>

        {{-- Horário de funcionamento --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
                Horário de Funcionamento
            </h2>
            @if($estabelecimento->horario_funcionamento)
            <p class="text-sm text-slate-600 whitespace-pre-line">{{ $estabelecimento->horario_funcionamento }}</p>
            @else
            <p class="text-sm text-slate-400">Não informado</p>
            @endif

            @if($estabelecimento->nome_empresarial)
            <div class="mt-4 pt-4 border-t border-slate-100">
                <p class="text-xs text-slate-400 mb-0.5">Razão social</p>
                <p class="text-sm text-slate-700">{{ $estabelecimento->nome_empresarial }}</p>
            </div>
            @endif
        </div>
    </div>

    {{-- Especialidades oferecidas --}}
    @if(count($especialidades) > 0)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-[#1594df]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
            </svg>
            Especialidades Oferecidas
        </h2>
        <div class="flex flex-wrap gap-2">
            @foreach($especialidades as $esp)
            <span class="px-3 py-1 rounded-full text-xs font-medium bg-sky-50 text-sky-700 border border-sky-100">{{ $esp->especialidade }}</span>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Leitos + Equipamentos --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

        {{-- Leitos --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-purple-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
                </svg>
                Leitos
            </h2>
            @forelse($leitos as $l)
            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                <div>
                    <p class="text-sm text-slate-700">{{ $l->tipo }}</p>
                    @if($l->sus)
                    <p class="text-xs text-green-600">SUS</p>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-neutral-800">{{ $l->total }} total</p>
                    <p class="text-xs text-slate-400">{{ $l->ocupados }} ocupados · {{ $l->total - $l->ocupados }} disponíveis</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-400">Sem leitos cadastrados.</p>
            @endforelse
        </div>

        {{-- Equipamentos --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
                <svg class="size-4 text-orange-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l5.654-4.654m5.005-3.676 3.942-3.942a1.5 1.5 0 0 0-2.121-2.121l-3.942 3.941" />
                </svg>
                Equipamentos
            </h2>
            @forelse($equipamentos as $eq)
            <div class="flex items-center justify-between py-2 border-b border-slate-50 last:border-0">
                <div>
                    <p class="text-sm text-slate-700">{{ $eq->nome }}</p>
                    <p class="text-xs text-slate-400">{{ $eq->tipo }}{{ $eq->sus ? ' · SUS' : '' }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-semibold text-neutral-800">{{ $eq->quantidade }}</p>
                    <p class="text-xs text-slate-400">{{ $eq->em_uso }} em uso</p>
                </div>
            </div>
            @empty
            <p class="text-sm text-slate-400">Sem equipamentos cadastrados.</p>
            @endforelse
        </div>
    </div>

    {{-- Profissionais --}}
    @if(count($profissionais) > 0)
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <h2 class="text-sm font-semibold text-slate-700 mb-4 flex items-center gap-2">
            <svg class="size-4 text-yellow-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            Profissionais ({{ count($profissionais) }})
        </h2>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-slate-600">
                <thead class="text-xs uppercase bg-slate-50 text-slate-400">
                    <tr>
                        <th class="px-4 py-2 font-semibold">Nome</th>
                        <th class="px-4 py-2 font-semibold">Especialidade</th>
                        <th class="px-4 py-2 font-semibold">CBO</th>
                        <th class="px-4 py-2 font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($profissionais as $p)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-4 py-2.5 font-medium text-neutral-800">{{ $p->nome }}</td>
                        <td class="px-4 py-2.5 text-slate-500">{{ $p->especialidade }}</td>
                        <td class="px-4 py-2.5 font-mono text-xs text-slate-400">{{ $p->cbo ?? '—' }}</td>
                        <td class="px-4 py-2.5">
                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $p->ativo ? 'bg-green-50 text-green-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $p->ativo ? 'Ativo' : 'Inativo' }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>
@endsection
