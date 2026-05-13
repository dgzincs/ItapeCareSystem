@section('title', 'Entrar — ItapeCare')
@extends('layouts.auth')
@section('content')

<div class="w-full max-w-sm mx-auto">

    {{-- Logo --}}
    <div class="flex flex-col items-center mb-8">
        <div class="flex items-center gap-3 mb-2">
            <svg width="40" height="40" viewBox="0 0 36 36" fill="none">
                <rect width="36" height="36" rx="10" fill="#1594df"/>
                <rect x="7" y="15" width="22" height="6" rx="2" fill="white"/>
                <rect x="15" y="7" width="6" height="22" rx="2" fill="white"/>
                <circle cx="18" cy="18" r="2.5" fill="#38aef2"/>
            </svg>
            <div>
                <p class="text-2xl font-bold text-neutral-900 tracking-tight leading-none">ItapeCare</p>
                <p class="text-[10px] text-neutral-400 uppercase tracking-widest mt-1">Gestão de Saúde</p>
            </div>
        </div>
        <p class="text-sm text-slate-500 mt-2">Acesse sua conta para continuar</p>
    </div>

    {{-- Card de login --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">

        {{-- Erro --}}
        @if(isset($error))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">
            {{ $error }}
        </div>
        @endif

        <form action="/auth/login" method="POST" class="space-y-5">
            {!! csrf_field() !!}
            

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5" for="email">
                    E-mail
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="admin@itapecare.gov.br"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-800
                           placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30
                           focus:border-[#1594df] transition"
                />
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5" for="password">
                    Senha
                </label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    class="w-full px-4 py-2.5 rounded-lg border border-slate-200 text-sm text-slate-800
                           placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-[#1594df]/30
                           focus:border-[#1594df] transition"
                />
            </div>

            <button
                type="submit"
                class="w-full bg-[#1594df] hover:bg-[#1280c4] text-white font-semibold py-2.5 px-4
                       rounded-lg text-sm transition-colors focus:outline-none focus:ring-2
                       focus:ring-[#1594df]/40">
                Entrar
            </button>

        </form>
    </div>

    @if(isset($success))
    <div class="mt-4 px-4 py-3 rounded-lg bg-green-50 border border-green-100 text-green-700 text-sm text-center">{{ $success }}</div>
    @endif

    <p class="text-center text-sm text-slate-500 mt-5">
        <a href="/auth/forgot-password" class="text-[#1594df] hover:underline">Esqueceu sua senha?</a>
        &nbsp;·&nbsp;
        Ainda não tem conta?
        <a href="/auth/register" class="text-[#1594df] hover:underline font-medium">Cadastre-se</a>
    </p>

    <p class="text-center text-xs text-slate-400 mt-4">
        Itapetininga · Secretaria Municipal de Saúde
    </p>

</div>

@endsection
