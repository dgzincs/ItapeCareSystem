{{--
    Uso: @include('components.pagination', ['page' => $page, 'totalPages' => $totalPages, 'total' => $total])
    Preserva todos os query params existentes, substituindo apenas 'page'.
--}}
@if($totalPages > 1)
@php
    $currentPath = '/' . ltrim(parse_url(\request()->getPathInfo(), PHP_URL_PATH), '/');
    $params = $_GET;
    $buildUrl = function (int $p) use ($params, $currentPath): string {
        $q = $params;
        $q['page'] = $p;
        return $currentPath . '?' . http_build_query($q);
    };
@endphp
<div class="flex items-center justify-between pt-4 border-t border-slate-100 mt-2">
    <p class="text-xs text-slate-400">
        Página <span class="font-medium text-slate-600">{{ $page }}</span> de <span class="font-medium text-slate-600">{{ $totalPages }}</span>
        &nbsp;·&nbsp; {{ $total }} registro(s)
    </p>
    <div class="flex items-center gap-1">
        {{-- Prev --}}
        @if($page > 1)
        <a href="{{ $buildUrl($page - 1) }}"
            class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-600 hover:bg-slate-50 transition-colors">
            ← Anterior
        </a>
        @else
        <span class="px-3 py-1.5 rounded-lg border border-slate-100 text-xs text-slate-300 cursor-not-allowed">← Anterior</span>
        @endif

        {{-- Page numbers (show at most 5 around current) --}}
        @php
            $start = max(1, $page - 2);
            $end   = min($totalPages, $page + 2);
        @endphp
        @if($start > 1)
        <a href="{{ $buildUrl(1) }}" class="px-3 py-1.5 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">1</a>
        @if($start > 2)
        <span class="px-1 text-xs text-slate-300">…</span>
        @endif
        @endif

        @for($i = $start; $i <= $end; $i++)
        @if($i === $page)
        <span class="px-3 py-1.5 rounded-lg bg-[#1594df] text-white text-xs font-medium">{{ $i }}</span>
        @else
        <a href="{{ $buildUrl($i) }}" class="px-3 py-1.5 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">{{ $i }}</a>
        @endif
        @endfor

        @if($end < $totalPages)
        @if($end < $totalPages - 1)
        <span class="px-1 text-xs text-slate-300">…</span>
        @endif
        <a href="{{ $buildUrl($totalPages) }}" class="px-3 py-1.5 rounded-lg text-xs text-slate-600 hover:bg-slate-50 transition-colors">{{ $totalPages }}</a>
        @endif

        {{-- Next --}}
        @if($page < $totalPages)
        <a href="{{ $buildUrl($page + 1) }}"
            class="px-3 py-1.5 rounded-lg border border-slate-200 text-xs text-slate-600 hover:bg-slate-50 transition-colors">
            Próxima →
        </a>
        @else
        <span class="px-3 py-1.5 rounded-lg border border-slate-100 text-xs text-slate-300 cursor-not-allowed">Próxima →</span>
        @endif
    </div>
</div>
@endif
