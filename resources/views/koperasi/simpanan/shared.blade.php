@push('styles')
<style>
    .savings {
        --primary: {{ $general_setting->theme_color_1 ?? $pengaturan->theme_color_1 ?? '#0a5c41' }};
        --secondary: {{ $general_setting->theme_color_2 ?? $pengaturan->theme_color_2 ?? '#117956' }};
        --line: #e2e8f0;
        --surface: white;
        --muted: #64748b;
        --soft: #f8fafc;
        color: #0f172a;
        font-size: 12px;
        font-variant-numeric: tabular-nums;
    }
    .dark .savings {
        --line: #334155;
        --surface: #0f172a;
        --soft: #1e293b;
        --muted: #94a3b8;
        color: #f8fafc;
    }
    .savings svg { width: 15px; height: 15px; flex-shrink: 0 }
    .savings h1 svg { width: 21px; height: 21px; color: var(--primary) }
    .savings .panel { background: var(--surface); border: 1px solid var(--line); border-radius: 12px; padding: 13px }
    .savings .muted { color: var(--muted) }
    .savings .control {
        display: inline-flex; align-items: center; justify-content: center; gap: 6px;
        padding: 0 14px; height: 34px; border-radius: 8px; font-weight: 700;
        background: var(--surface); border: 1px solid var(--line); cursor: pointer;
    }
    .savings .control:hover { opacity: .85 }
    .savings .primary, .savings .control[aria-pressed=true] { background: var(--primary); border-color: transparent; color: white }
    .savings .prefix { position: absolute; top: 10px; left: 11px; color: var(--muted); pointer-events: none }
    .savings .entry {
        width: 100%; height: 34px; border-radius: 8px; padding: 0 30px 0 34px;
        background: var(--surface); border: 1px solid var(--line); font-size: 12px; font-weight: 600;
    }
    .savings .entry:focus { border-color: var(--primary); --tw-ring-color: color-mix(in srgb,var(--primary) 20%,transparent); --tw-ring-offset-width: 1px }
    .savings .ledger { overflow-x: auto; padding: 0 }
    .savings table { width: 100%; text-align: left; white-space: nowrap }
    .savings th { padding: 9px 12px; color: white; background: var(--secondary); font-size: 11px }
    .savings thead tr:first-child th { background: var(--primary); font-size: 13px; padding-block: 12px }
    .savings td { padding: 6px 12px; height: 36px; border-top: 1px solid var(--line) }
    .savings tbody tr:hover, .savings .soft { background: var(--soft) }
    .savings .action { display: inline-flex; align-items: center; justify-content: center; width: 24px; height: 24px; border-radius: 6px; vertical-align: middle }
    .savings .action:hover { box-shadow: inset 0 0 0 1px currentColor }
    .savings .empty { padding: 48px 12px; text-align: center; color: var(--muted) }
    .savings .field-group .entry { height: 36px }
    .savings .field-group [aria-invalid=true] { border-color: #f43f5e; box-shadow: 0 0 0 1px #f43f5e }
    .savings .field-group:has([aria-invalid=true]) .prefix { color: #f43f5e }
    .savings [x-cloak] { display: none !important }
    .savings .field-group .prefix { z-index: 20 }
    .savings .field-group .select2-container .select2-selection--single {
        height: 36px !important; border-radius: 8px !important; padding-left: 36px !important;
        background: var(--surface) !important; border-color: var(--line) !important;
    }
    .savings .field-group .select2-selection--single .select2-selection__rendered { color: inherit !important; font-size: 12px !important }
    .savings .field-group .select2-selection__arrow { display: none !important }
    .savings .field-group [aria-invalid=true] + .select2-container .select2-selection--single { border-color: #f43f5e !important }
</style>
@endpush
@push('myscript')
<script src="https://cdn.jsdelivr.net/npm/lucide@0.468.0/dist/umd/lucide.min.js"></script>
<script>window.lucide?.createIcons();</script>
@endpush

<header class="flex flex-wrap items-center justify-between gap-3">
    <div>
        <h1 class="flex items-center gap-2 text-xl sm:text-2xl font-black tracking-tight">
            <i data-lucide="piggy-bank"></i> @yield('titlepage')
        </h1>
        <p class="muted mt-0.5">{{ $description }}</p>
    </div>
    <div class="flex flex-wrap gap-3 items-center">
        <nav class="muted flex gap-2 items-center" aria-label="Breadcrumb">
            <a href="{{ route('dashboard.index') }}">Dashboard</a> / Koperasi /
            @if(request()->routeIs('simpanan.show'))
                <a href="{{ route('simpanan.index') }}">Simpanan</a> / Buku
            @else
                Simpanan
            @endif
        </nav>
        @yield('saving-actions')
    </div>
</header>
