@extends('layouts.app')
@section('titlepage', 'Detail Percakapan Aisah')

@section('content')
<div class="space-y-5">

    {{-- ── Breadcrumb / Back ── --}}
    <div class="flex items-center gap-3">
        <a href="{{ route('aisah-chat.index') }}"
            class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-slate-700 transition">
            <i class="ti ti-arrow-left"></i> Kembali ke Riwayat
        </a>
    </div>

    {{-- ── Info Sesi ── --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl p-5 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl flex items-center justify-center text-white"
                    style="background:linear-gradient(135deg,#16a34a,#15803d);">
                    <i class="ti ti-message-chatbot text-2xl"></i>
                </div>
                <div>
                    <h1 class="font-bold text-slate-800 text-base leading-tight">Detail Percakapan</h1>
                    <p class="text-slate-400 text-xs font-mono mt-0.5">Token: {{ $chatSession->session_token }}</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-3 text-xs">
                <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 text-slate-600 rounded-lg px-3 py-1.5">
                    <i class="ti ti-network text-slate-400"></i> {{ $chatSession->ip_address ?? '-' }}
                </span>
                <span class="inline-flex items-center gap-1.5 bg-green-50 border border-green-200 text-green-700 rounded-lg px-3 py-1.5">
                    <i class="ti ti-message-2 text-green-500"></i> {{ $chatSession->message_count }} pesan
                </span>
                <span class="inline-flex items-center gap-1.5 bg-slate-50 border border-slate-200 text-slate-600 rounded-lg px-3 py-1.5">
                    <i class="ti ti-clock text-slate-400"></i>
                    {{ $chatSession->started_at ? $chatSession->started_at->format('d M Y, H:i') : '-' }}
                </span>
            </div>
        </div>
        @if($chatSession->page_origin)
            <div class="mt-3 text-xs text-slate-400">
                <i class="ti ti-link mr-1"></i>Dari halaman: <span class="text-slate-600">{{ $chatSession->page_origin }}</span>
            </div>
        @endif
    </div>

    {{-- ── Percakapan (tampilan mirip chat) ── --}}
    <div class="bg-white border border-slate-200/80 rounded-2xl shadow-xs overflow-hidden">
        <div class="border-b border-slate-100 px-5 py-3 flex items-center gap-2">
            <i class="ti ti-messages text-green-600"></i>
            <span class="text-sm font-semibold text-slate-700">Percakapan ({{ $messages->count() }} pesan)</span>
        </div>

        <div class="p-5 space-y-4" style="background:#f8faf9; min-height: 200px;">
            @forelse($messages as $msg)
                @if($msg->role === 'user')
                    {{-- Pesan dari pengunjung (kanan) --}}
                    <div class="flex justify-end gap-3">
                        <div class="max-w-[70%]">
                            <div class="rounded-2xl rounded-br-sm px-4 py-2.5 text-sm text-white leading-relaxed"
                                style="background:linear-gradient(135deg,#16a34a,#15803d); white-space:pre-wrap;">{{ $msg->message }}</div>
                            <div class="text-xs text-slate-400 mt-1 text-right">
                                Pengunjung · {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}
                            </div>
                        </div>
                        <div class="w-7 h-7 rounded-full flex-shrink-0 bg-slate-200 flex items-center justify-center">
                            <i class="ti ti-user text-slate-500 text-sm"></i>
                        </div>
                    </div>
                @else
                    {{-- Pesan dari Aisah (kiri) --}}
                    <div class="flex gap-3">
                        <div class="w-7 h-7 rounded-full flex-shrink-0 flex items-center justify-center"
                            style="background:linear-gradient(135deg,#16a34a,#15803d);">
                            <i class="ti ti-robot text-white text-sm"></i>
                        </div>
                        <div class="max-w-[70%]">
                            <div class="bg-white rounded-2xl rounded-bl-sm px-4 py-2.5 text-sm text-slate-700 shadow-sm border border-slate-100 leading-relaxed"
                                style="white-space:pre-wrap;">
                                @if(str_starts_with($msg->message, '[ERROR]'))
                                    <span class="text-red-500">{{ $msg->message }}</span>
                                @else
                                    {{ $msg->message }}
                                @endif
                            </div>
                            <div class="text-xs text-slate-400 mt-1 ml-1 flex items-center gap-2">
                                <span>Aisah{{ $msg->ai_provider ? ' · ' . $msg->ai_provider : '' }}</span>
                                <span>· {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}</span>
                                @if($msg->response_time_ms)
                                    <span class="bg-slate-100 rounded px-1.5 py-0.5">{{ $msg->response_time_ms }}ms</span>
                                @endif
                                @if($msg->context_retrieved)
                                    <span class="bg-green-50 text-green-600 rounded px-1.5 py-0.5">RAG ✓</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @empty
                <div class="text-center py-12 text-slate-400">
                    <i class="ti ti-message-off text-3xl block mb-2"></i>
                    <span class="text-sm">Belum ada pesan di sesi ini</span>
                </div>
            @endforelse
        </div>
    </div>

    {{-- ── Hapus Sesi ── --}}
    <div class="flex justify-end">
        <form method="POST" action="{{ route('aisah-chat.destroy', $chatSession) }}"
            onsubmit="return confirm('Hapus sesi ini dan semua pesannya secara permanen?')">
            @csrf @method('DELETE')
            <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-red-50 text-red-600 text-sm font-semibold hover:bg-red-100 border border-red-200 transition">
                <i class="ti ti-trash"></i> Hapus Sesi Ini
            </button>
        </form>
    </div>

</div>
@endsection
