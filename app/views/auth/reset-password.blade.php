@section('title', 'Redefinir senha — ItapeCare')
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
        <p class="text-sm text-slate-500 mt-2">Redefinir senha</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">

        @if(isset($error))
        <div class="mb-4 px-4 py-3 rounded-lg bg-red-50 border border-red-100 text-red-600 text-sm">{{ $error }}</div>
        @endif

        <h2 class="text-lg font-semibold text-neutral-800 mb-1">Nova senha</h2>
        <p class="text-sm text-slate-500 mb-6">Escolha uma senha forte com pelo menos 8 caracteres.</p>

        <form method="POST" action="/auth/reset-password" class="space-y-4">
            {!! csrf_field() !!}
            
            <input type="hidden" name="token" value="{{ $token ?? '' }}">

            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Nova senha</label>
                <input type="password" name="password" required minlength="8"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df]"
                    placeholder="Mínimo 8 caracteres">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-600 mb-1">Confirmar nova senha</label>
                <input type="password" name="password_confirmation" required minlength="8"
                    class="w-full px-3 py-2.5 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#1594df]/30 focus:border-[#1594df]"
                    placeholder="Repita a nova senha">
            </div>
            <button type="submit"
                class="w-full py-2.5 bg-[#1594df] hover:bg-[#1280c4] text-white text-sm font-medium rounded-lg transition-colors">
                Redefinir senha
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            <a href="/auth/login" class="text-[#1594df] hover:underline">Voltar para o login</a>
        </p>
    </div>
</div>

@endsection
