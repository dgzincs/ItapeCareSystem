@section('title', 'Recuperar senha — ItapeCare')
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
        <p class="text-sm text-slate-500 mt-2">Recuperação de senha</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">

        @if(isset($error))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">{{ $error }}</div>
        @endif

        @if(isset($enviado) && $enviado)
        <div class="mb-4 px-4 py-3 rounded-lg bg-green-50 border border-green-100 text-green-700 text-sm">
            Se o e-mail informado estiver cadastrado, você receberá o link de recuperação em breve.
        </div>
        <a href="/auth/login" class="block text-center text-sm text-[#1594df] hover:underline mt-4">Voltar para o login</a>

        @elseif(isset($token_gerado))
        {{-- Ambiente dev: exibir token em tela (sem servidor de e-mail) --}}
        <div class="mb-4 px-4 py-3 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm">
            <p class="font-semibold mb-1">Ambiente de desenvolvimento</p>
            <p class="text-xs mb-3">Em produção, este link seria enviado por e-mail para <strong>{{ $email }}</strong>. Use o link abaixo para redefinir sua senha:</p>
            <a href="/auth/reset-password?token={{ $token_gerado }}"
                class="break-all text-xs font-mono text-[#1594df] hover:underline">
                /auth/reset-password?token={{ $token_gerado }}
            </a>
        </div>
        <a href="/auth/login" class="block text-center text-sm text-slate-500 hover:underline mt-4">Voltar para o login</a>

        @else
        <h2 class="text-lg font-semibold text-neutral-800 mb-1">Esqueceu sua senha?</h2>
        <p class="text-sm text-slate-500 mb-6">Informe seu e-mail cadastrado e enviaremos as instruções para redefinição.</p>

        <form method="POST" action="/auth/forgot-password" class="space-y-4">
            {!! csrf_field() !!}
            
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">E-mail</label>
                <input type="email" name="email" required autofocus
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df]"
                    placeholder="seu@email.com">
            </div>
            <button type="submit"
                class="w-full py-2.5 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                Enviar instruções
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            Lembrou a senha? <a href="/auth/login" class="text-[#1594df] hover:underline">Entrar</a>
        </p>
        @endif

    </div>
</div>

@endsection
