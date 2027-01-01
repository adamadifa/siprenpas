@extends('layouts.app')
@section('titlepage', 'Edit Penilaian Kepala Unit')

@php
    $themeColor1 = $general_setting->theme_color_1 ?? '#0a5c41';
@endphp

@section('content')
<div class="space-y-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-3">
            <a href="{{ route('penilaiankepalaunit.index') }}"
               class="w-9 h-9 rounded-lg bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 flex items-center justify-center shadow-xs transition shrink-0">
                <i class="ti ti-arrow-left text-base"></i>
            </a>
            <div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-800 tracking-tight">Edit Penilaian Kepala Unit</h1>
                <p class="text-[11px] text-slate-500">Perbarui skor atau data penilaian administrasi kepala sekolah / madrasah.</p>
            </div>
        </div>
        <nav class="flex items-center gap-1.5 text-[11px] font-medium text-slate-500">
            <a href="{{ route('dashboard.index') }}" class="hover:text-slate-800 transition-colors inline-flex items-center gap-1">
                <i class="ti ti-smart-home text-xs"></i> Dashboard
            </a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <a href="{{ route('penilaiankepalaunit.index') }}" class="hover:text-slate-800 transition-colors">Penilaian Kepala Unit</a>
            <i class="ti ti-chevron-right text-[10px] text-slate-400"></i>
            <span class="font-bold text-slate-800">Edit Angket</span>
        </nav>
    </div>

    @if ($errors->any())
        <div class="p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <div class="font-bold flex items-center gap-1.5">
                <i class="ti ti-alert-circle text-sm"></i>
                <span>Periksa kembali isian form:</span>
            </div>
            <ul class="list-disc pl-5 space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penilaiankepalaunit.update', Crypt::encrypt($penilaian->id)) }}" method="POST" class="v2-validate" novalidate>
        @csrf
        @method('PUT')
        @include('msdm.penilaian_kepala_unit._form')
    </form>
</div>
@endsection
