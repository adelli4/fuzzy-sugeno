@extends('layout')
@section('title', 'Tambah Pelanggan - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Tambah pelanggan</h1>
    <p>Masukkan agregat belanja dan transaksi pelanggan untuk satu bulan tertentu.</p>
</div>
<section class="panel">
    @include('pelanggan._form', ['pelanggan' => null])
</section>
<div class="back-link">
    <a class="button button--secondary" href="{{ route('pelanggan.index') }}">Kembali ke pelanggan</a>
</div>
@endsection
