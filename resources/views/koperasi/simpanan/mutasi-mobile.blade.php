@extends('layouts.mobile.app')
@section('content')
    @include('koperasi.simpanan.mobile', [
        'overview'=>false,
        'label'=>$saldo_simpanan->jenis_simpanan ?? 'Simpanan',
        'amount'=>$saldo_simpanan->jumlah ?? 0
    ])
@endsection
