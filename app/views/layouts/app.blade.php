<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <link rel="icon" type="image/x-icon" href="{{ assets('img/favicon.ico') }}">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
    <title>@yield('title', 'ItapeCare')</title>
    @vite('app/views/css/app.css')
    <style>
        dialog {
            border: none;
            margin: auto;
            max-height: calc(100vh - 2rem);
            overflow-y: auto;
            width: calc(100vw - 2rem);
        }
        @media (min-width: 640px) {
            dialog { width: auto; }
        }
        dialog::backdrop { background: rgba(0, 0, 0, 0.45); }

        @media print {
            aside, nav, .print\:hidden { display: none !important; }
            body { background: white !important; }
            main { overflow: visible !important; height: auto !important; }
            .rounded-2xl { border-radius: 0 !important; }
            .shadow-sm { box-shadow: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 h-screen flex">

    {{-- Flash message --}}
    @php
        $flash     = $_SESSION['flash_msg']  ?? null;
        $flashType = $_SESSION['flash_type'] ?? null;
        if ($flash) { $_SESSION['flash_msg'] = null; $_SESSION['flash_type'] = null; }
        // Variáveis de sessão disponíveis globalmente nas views
        $sessionRole      = $_SESSION['user_role']      ?? null;
        $sessionUserId    = $_SESSION['user_id']        ?? null;
        $sessionPacId     = $_SESSION['paciente_id']    ?? null;
        $sessionProfId    = $_SESSION['profissional_id'] ?? null;
        $sessionUserName  = $_SESSION['user_name']      ?? null;
    @endphp
    @if($flash)
    <div id="flash-msg" class="fixed top-4 right-4 z-50 flex items-center gap-3 px-5 py-3 rounded-xl shadow-lg text-sm font-medium border
        {{ $flashType === 'error' ? 'bg-red-50 text-red-700 border-red-200' : 'bg-green-50 text-green-700 border-green-200' }}">
        <span>{{ $flash }}</span>
        <button onclick="document.getElementById('flash-msg').remove()" class="text-xl leading-none opacity-50 hover:opacity-100">&times;</button>
    </div>
    @endif

    {{-- Overlay para fechar sidebar no mobile --}}
    <div id="sidebar-overlay"
         class="fixed inset-0 bg-black/40 z-30 hidden md:hidden"
         onclick="closeSidebar()"></div>

    {{-- Botão hamburger (mobile) --}}
    <button id="btn-menu" onclick="openSidebar()"
        class="fixed top-3 left-3 z-50 flex items-center justify-center size-9 rounded-xl bg-white border border-slate-200 shadow-sm text-slate-600 hover:text-sky-600 md:hidden">
        <svg class="size-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
        </svg>
    </button>

    <!-- Sidebar -->
    <aside id="sidebar"
           class="fixed top-0 left-0 h-screen w-64 z-40 -translate-x-full md:translate-x-0 transition-transform duration-200 ease-in-out md:relative md:shrink-0 md:block">
        @include('components.sidebar')
    </aside>

    <!-- Main content -->
    <main class="flex-1 h-full overflow-hidden">
        @yield('content')
    </main>

    {{-- Modal de confirmação de exclusão (global) --}}
    <dialog id="modal-confirm-delete" class="rounded-2xl shadow-xl p-0 w-full max-w-sm">
        <div class="p-6">
            <div class="flex items-center gap-3 mb-3">
                <span class="flex items-center justify-center size-10 rounded-full bg-red-50 shrink-0">
                    <svg class="size-5 text-red-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                    </svg>
                </span>
                <h3 class="text-base font-semibold text-neutral-800">Confirmar exclusão</h3>
            </div>
            <p id="modal-confirm-msg" class="text-sm text-slate-500 mb-5">Tem certeza que deseja excluir este registro? Esta ação não pode ser desfeita.</p>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="document.getElementById('modal-confirm-delete').close()"
                    class="px-4 py-2 text-sm text-slate-600 border border-slate-200 rounded-lg hover:bg-slate-50">Cancelar</button>
                <button id="modal-confirm-btn" type="button"
                    class="px-4 py-2 text-sm font-medium text-white bg-red-500 hover:bg-red-600 rounded-lg">Excluir</button>
            </div>
        </div>
    </dialog>

    <script>
    function openSidebar() {
        document.getElementById('sidebar').classList.remove('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.remove('hidden');
        document.getElementById('btn-menu').classList.add('hidden');
    }
    function closeSidebar() {
        document.getElementById('sidebar').classList.add('-translate-x-full');
        document.getElementById('sidebar-overlay').classList.add('hidden');
        document.getElementById('btn-menu').classList.remove('hidden');
    }
    </script>

    <script>
    (function () {
        var _pendingForm = null;

        document.addEventListener('submit', function (e) {
            var form = e.target;
            var action = form.getAttribute('action') || '';
            var isDelete = form.hasAttribute('data-confirm-delete') || /\/delete$/.test(action);
            if (!isDelete) return;
            if (_pendingForm === form) { _pendingForm = null; return; } // allow re-submit after confirm
            e.preventDefault();
            var msg = form.getAttribute('data-confirm-msg') || 'Tem certeza que deseja excluir este registro? Esta ação não pode ser desfeita.';
            document.getElementById('modal-confirm-msg').textContent = msg;
            var modal = document.getElementById('modal-confirm-delete');
            modal.showModal();
            var btn = document.getElementById('modal-confirm-btn');
            btn.onclick = function () {
                modal.close();
                _pendingForm = form;
                form.submit();
            };
        });
    })();
    </script>
</body>
</html>
