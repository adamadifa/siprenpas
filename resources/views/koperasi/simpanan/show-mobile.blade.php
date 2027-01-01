@extends('layouts.mobile.app')
@section('content')
    @include('koperasi.simpanan.mobile', [
        'overview'=>true,
        'label'=>$karyawan->nama_lengkap.' · '.$anggota->no_anggota,
        'amount'=>$saldosimpanan->total_saldo ?? 0
    ])
@endsection
