@extends('layouts.app')
@section('titlepage', 'Simpanan Saya')
@section('content')
<div class="savings w-full space-y-3.5">
    @include('koperasi.simpanan.shared', ['description'=>'Lihat saldo dan mutasi setiap jenis simpanan.'])
    @if($karyawan)
        <section class="panel flex items-center gap-3">
            @if($karyawan->foto && file_exists(public_path('storage/'.$karyawan->foto)))
                <img class="rounded-lg w-10 h-10 object-cover" src="{{ asset('storage/'.$karyawan->foto) }}" alt="">
            @else
                <span class="primary rounded-lg w-10 h-10 flex items-center justify-center"><i data-lucide="user"></i></span>
            @endif
            <div>
                <h2 class="font-bold text-sm">{{ $karyawan->nama_lengkap }} · {{ $karyawan->npp }}</h2>
                <p class="muted">{{ implode(' · ', array_filter([$karyawan->nama_jabatan, $karyawan->nama_dept, $karyawan->nama_unit])) }}</p>
            </div>
        </section>
    @endif
    @if(!$is_member)
        <p class="rounded-xl p-3 border border-amber-200 bg-amber-50 text-amber-800">Anda belum terdaftar sebagai anggota koperasi. Hubungi pengurus untuk mendaftar.</p>
    @else
        @include('koperasi.simpanan.balances', ['total'=>$total_saldo])
        @include('koperasi.simpanan.mutasi_desktop', ['summary'=>true])
        @include('koperasi.simpanan.dialog', ['owner'=>$karyawan->nama_lengkap ?? 'Anggota koperasi', 'width'=>780])
    @endif
</div>
@endsection
