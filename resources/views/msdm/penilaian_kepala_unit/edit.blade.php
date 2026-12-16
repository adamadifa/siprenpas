@extends('layouts.app')
@section('titlepage', 'Edit Penilaian Kepala Unit')

@section('content')
<div class="space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-1">
        <div class="flex items-center gap-3">
            <a href="{{ route('penilaiankepalaunit.index') }}" class="w-9 h-9 rounded-xl bg-white border border-slate-200 text-slate-600 hover:text-emerald-700 flex items-center justify-center shadow-2xs transition">
                <i class="ti ti-arrow-left text-lg"></i>
            </a>
            <div>
                <h1 class="text-xl font-black text-slate-900 tracking-tight">Edit Penilaian Kepala Unit</h1>
                <p class="text-xs text-slate-500">Perbarui skor atau data penilaian administrasi kepala sekolah / madrasah.</p>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs space-y-1">
            <div class="font-bold">Periksa kembali isian form:</div>
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('penilaiankepalaunit.update', Crypt::encrypt($penilaian->id)) }}" method="POST">
        @csrf
        @method('PUT')
        @include('msdm.penilaian_kepala_unit._form')
    </form>
</div>
@endsection
