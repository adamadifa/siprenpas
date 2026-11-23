@extends('layouts.app')
@section('titlepage', 'Riwayat Chat Aisah')

@section('content')
<div class="space-y-5">

    {{-- ── Header ── --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
        <div class="flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white"
                style="background:linear-gradient(135deg,#16a34a,#15803d);">
                <i class="ti ti-message-chatbot text-2xl"></i>
            </div>
            <div>
                <h1 class="font-bold text-slate-800 text-lg leading-tight">Riwayat Chat Aisah</h1>
                <p class="text-slate-500 text-sm">Percakapan pengunjung web Al Amin dengan Aisah AI</p>
            </div>
        </div>
        <div class="text-sm text-slate-500 bg-slate-50 border border-slate-200 rounded-xl px-4 py-2">
            <span class="font-semibold text-slate-700">{{ number_format($sessions->total()) }}</span> total sesi
        </div>
    </div>

    {{-- ── Filter Pencarian ── --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-4 shadow-xs">
        <form method="GET" action="{{ route('aisah-chat.index') }}" class="flex gap-3">
            <input type="text" name="search" value="{{ $search }}"
                placeholder="Cari IP, halaman asal, atau token sesi..."
                class="flex-1 rounded-xl border border-slate-200 px-4 py-2 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent">
            <button type="submit"
                class="px-4 py-2 rounded-xl text-white text-sm font-semibold transition hover:opacity-90"
                style="background:linear-gradient(135deg,#16a34a,#15803d);">
                <i class="ti ti-search mr-1"></i> Cari
            </button>
            @if($search)
                <a href="{{ route('aisah-chat.index') }}"
                    class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-sm font-semibold hover:bg-slate-200 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    {{-- ── Success alert ── --}}
    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-xl px-4 py-3 text-sm flex items-center gap-2">
            <i class="ti ti-circle-check text-green-500 text-lg"></i>
            {{ session('success') }}
        </div>
    @endif

    {{-- ── Tabel Sesi ── --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/60">
                        <th class="text-left font-semibold text-slate-500 px-5 py-3.5 text-xs uppercase tracking-wider">#</th>
                        <th class="text-left font-semibold text-slate-500 px-4 py-3.5 text-xs uppercase tracking-wider">IP / Asal Halaman</th>
                        <th class="text-center font-semibold text-slate-500 px-4 py-3.5 text-xs uppercase tracking-wider">Pesan</th>
                        <th class="text-left font-semibold text-slate-500 px-4 py-3.5 text-xs uppercase tracking-wider">Mulai Chat</th>
                        <th class="text-left font-semibold text-slate-500 px-4 py-3.5 text-xs uppercase tracking-wider">Terakhir Aktif</th>
                        <th class="text-center font-semibold text-slate-500 px-4 py-3.5 text-xs uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($sessions as $i => $session)
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-5 py-3.5 text-slate-400 text-xs font-mono">
                                {{ ($sessions->currentPage() - 1) * $sessions->perPage() + $i + 1 }}
                            </td>
                            <td class="px-4 py-3.5">
                                <div class="font-semibold text-slate-700 text-xs font-mono">{{ $session->ip_address ?? '-' }}</div>
                                <div class="text-slate-400 text-xs mt-0.5 truncate max-w-[200px]">{{ $session->page_origin ?? '-' }}</div>
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-semibold"
                                    style="background:#dcfce7;color:#15803d;">
                                    <i class="ti ti-message-2"></i>
                                    {{ $session->message_count }}
                                </span>
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 text-xs whitespace-nowrap">
                                {{ $session->started_at ? $session->started_at->format('d/m/Y H:i') : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-slate-500 text-xs whitespace-nowrap">
                                {{ $session->last_active_at ? $session->last_active_at->diffForHumans() : '-' }}
                            </td>
                            <td class="px-4 py-3.5 text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('aisah-chat.show', $session) }}"
                                        class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold text-white transition hover:opacity-90"
                                        style="background:linear-gradient(135deg,#16a34a,#15803d);">
                                        <i class="ti ti-eye"></i> Lihat
                                    </a>
                                    <form method="POST" action="{{ route('aisah-chat.destroy', $session) }}"
                                        onsubmit="return confirm('Hapus sesi ini dan semua pesannya?')">
                                        @csrf @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-semibold bg-red-50 text-red-600 hover:bg-red-100 transition">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-16 text-slate-400">
                                <i class="ti ti-message-off text-4xl block mb-2"></i>
                                <span class="text-sm">Belum ada riwayat chat{{ $search ? ' yang sesuai pencarian' : '' }}</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($sessions->hasPages())
            <div class="px-5 py-4 border-t border-slate-100">
                {{ $sessions->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
