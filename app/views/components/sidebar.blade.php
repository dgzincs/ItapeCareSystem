@php
    $path = '/' . ltrim(parse_url(\request()->getPathInfo(), PHP_URL_PATH), '/');
    $active = fn($route) => ($path === $route || ($route !== '/' && str_starts_with($path, $route)))
        ? 'bg-sky-50 text-sky-700 font-semibold'
        : 'text-slate-600 hover:bg-sky-50 hover:text-sky-700';

    // Badge: consultas aguardando atendimento
    $consultasPendentes = 0;
    try {
        $role = ($sessionRole ?? null);
        if ($role === 'gestor') {
            $r = \Illuminate\Database\Capsule\Manager::selectOne(
                "SELECT COUNT(*) as c FROM consultas WHERE status = 'Solicitado'"
            );
            $consultasPendentes = $r->c ?? 0;
        } elseif ($role === 'medico') {
            $profId = ($sessionProfId ?? null);
            if ($profId) {
                $prof = \Illuminate\Database\Capsule\Manager::selectOne(
                    "SELECT especialidade, estabelecimento_id FROM profissionais WHERE id = ? LIMIT 1", [$profId]
                );
                if ($prof) {
                    $r = \Illuminate\Database\Capsule\Manager::selectOne(
                        "SELECT COUNT(*) as c FROM consultas WHERE status = 'Solicitado' AND especialidade = ? AND estabelecimento_id = ?",
                        [$prof->especialidade, $prof->estabelecimento_id]
                    );
                    $consultasPendentes = $r->c ?? 0;
                }
            }
        } elseif ($role === 'paciente') {
            $pacId = ($sessionPacId ?? null);
            if ($pacId) {
                $r = \Illuminate\Database\Capsule\Manager::selectOne(
                    "SELECT COUNT(*) as c FROM consultas WHERE status = 'Solicitado' AND paciente_id = ?", [$pacId]
                );
                $consultasPendentes = $r->c ?? 0;
            }
        }
    } catch (\Exception $e) {}
@endphp

<aside class="h-screen w-64 bg-white border-r border-slate-100 flex flex-col">

    {{-- Logo --}}
    <div class="px-5 py-5 border-b border-slate-100 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <svg width="36" height="36" viewBox="0 0 36 36" fill="none">
                <rect width="36" height="36" rx="10" fill="#1594df"/>
                <rect x="7" y="15" width="22" height="6" rx="2" fill="white"/>
                <rect x="15" y="7" width="6" height="22" rx="2" fill="white"/>
                <circle cx="18" cy="18" r="2.5" fill="#38aef2"/>
            </svg>
            <div>
                <p class="text-xl font-bold text-neutral-900 tracking-tight leading-none">ItapeCare</p>
                <p class="text-[10px] text-neutral-400 uppercase tracking-widest mt-1">Gestão de Saúde</p>
            </div>
        </div>
        {{-- Fechar sidebar (mobile) --}}
        <button onclick="closeSidebar()" class="md:hidden p-1 text-slate-400 hover:text-slate-600">
            <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navegação --}}
    <nav class="flex-1 px-3 py-5 space-y-0.5 overflow-y-auto">

        {{-- Geral --}}
        <p class="px-3 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Geral</p>

        <a href="/" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
            </svg>
            Dashboard
        </a>

        <a href="/reports" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/reports') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
            </svg>
            Relatórios
        </a>

        <a href="/indicators" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/indicators') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 14.25v2.25m3-4.5v4.5m3-6.75v6.75m3-9v9M6 20.25h12A2.25 2.25 0 0 0 20.25 18V6A2.25 2.25 0 0 0 18 3.75H6A2.25 2.25 0 0 0 3.75 6v12A2.25 2.25 0 0 0 6 20.25Z" />
            </svg>
            Indicadores SUS
        </a>

        {{-- Atendimento --}}
        <p class="px-3 mt-4 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Atendimento</p>

        @if(in_array(($sessionRole ?? null), ['gestor', 'medico']))
        <a href="/pacientes" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/pacientes') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 0 0 3.741-.479 3 3 0 0 0-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0 1 12 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 0 1 6 18.719m12 0a5.971 5.971 0 0 0-.941-3.197m0 0A5.995 5.995 0 0 0 12 12.75a5.995 5.995 0 0 0-5.058 2.772m0 0a3 3 0 0 0-4.681 2.72 8.986 8.986 0 0 0 3.74.477m.94-3.197a5.971 5.971 0 0 0-.94 3.197M15 6.75a3 3 0 1 1-6 0 3 3 0 0 1 6 0Zm6 3a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Zm-13.5 0a2.25 2.25 0 1 1-4.5 0 2.25 2.25 0 0 1 4.5 0Z" />
            </svg>
            Pacientes
        </a>
        @endif

        <a href="/consultas/agendar" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/consultas/agendar') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
            </svg>
            Agendar Consulta
        </a>

        <a href="/consultas" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/consultas') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <span class="flex-1">Consultas</span>
            @if($consultasPendentes > 0)
            <span class="inline-flex items-center justify-center min-w-5 h-5 px-1 rounded-full bg-sky-500 text-white text-[10px] font-bold">
                {{ $consultasPendentes > 99 ? '99+' : $consultasPendentes }}
            </span>
            @endif
        </a>

        <a href="/profissionais" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/profissionais') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            Profissionais
        </a>

        <a href="/especialidades" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/especialidades') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
            </svg>
            Especialidades
        </a>

        {{-- Infraestrutura --}}
        <p class="px-3 mt-4 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Infraestrutura</p>

        <a href="/establishments" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/establishments') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" />
            </svg>
            Estabelecimentos
        </a>

        <a href="/leitos" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/leitos') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z" />
            </svg>
            Leitos
        </a>

        <a href="/equipaments" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/equipaments') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.42 15.17 17.25 21A2.652 2.652 0 0 0 21 17.25l-5.877-5.877M11.42 15.17l2.496-3.03c.317-.384.74-.626 1.208-.766M11.42 15.17l-4.655 5.653a2.548 2.548 0 1 1-3.586-3.586l5.654-4.654m5.005-3.676 3.942-3.942a1.5 1.5 0 0 0-2.121-2.121l-3.942 3.941" />
            </svg>
            Equipamentos
        </a>

        {{-- Vigilância --}}
        <p class="px-3 mt-4 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Vigilância</p>

        <a href="/doencas" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/doencas') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
            </svg>
            Doenças Notificáveis
        </a>

        <a href="/focos" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/focos') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
            </svg>
            Mapa de Focos
        </a>

        {{-- Conta --}}
        <p class="px-3 mt-4 mb-2 text-xs font-semibold text-slate-400 uppercase tracking-wider">Conta</p>

        @if(($sessionRole ?? null) === 'medico' && ($sessionProfId ?? null))
        <a href="/profissionais/{{ ($sessionProfId ?? null) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/profissionais/' . ($sessionProfId ?? null)) }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25ZM6.75 12h.008v.008H6.75V12Zm0 3h.008v.008H6.75V15Zm0 3h.008v.008H6.75V18Z" />
            </svg>
            Meu Cadastro
        </a>
        @endif

        @if(($sessionRole ?? null) === 'paciente' && ($sessionPacId ?? null))
        <a href="/pacientes/{{ ($sessionPacId ?? null) }}" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/pacientes/' . ($sessionPacId ?? null)) }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
            </svg>
            Meu Prontuário
        </a>
        @endif

        @if(($sessionRole ?? null) === 'gestor')
        <a href="/usuarios" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/usuarios') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
            </svg>
            Usuários
        </a>
        @endif

        <a href="/perfil" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition-colors {{ $active('/perfil') }}">
            <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
            </svg>
            Perfil
        </a>

    </nav>

    {{-- Usuário + Logout --}}
    <div class="px-3 py-4 border-t border-slate-100">
        <div class="px-3 py-2 mb-1">
            <p class="text-xs font-medium text-slate-700 truncate">{{ ($sessionUserName ?? 'Usuário') }}</p>
            <p class="text-[10px] text-slate-400 capitalize">{{ ($sessionRole ?? '') }}</p>
        </div>
        <form action="/auth/logout" method="POST">
            {!! csrf_field() !!}
            <button type="submit"
                class="flex items-center gap-3 px-3 py-2 w-full rounded-lg text-sm font-medium
                       text-red-500 hover:bg-red-50 transition-colors">
                <svg class="size-4.5 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                </svg>
                Sair
            </button>
        </form>
    </div>

</aside>
