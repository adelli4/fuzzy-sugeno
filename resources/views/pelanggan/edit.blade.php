@extends('layout')
@section('title', 'Edit Pelanggan - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Edit pelanggan {{ $pelanggan->nama }}</h1>
    <p>Perubahan akan dihitung ulang dan dicatat sebagai keputusan terbaru.</p>
</div>
<section class="panel">
    @include('pelanggan._form', ['pelanggan' => $pelanggan])
</section>
<div class="back-link">
    <a class="button button--secondary" href="{{ route('pelanggan.index') }}">Kembali ke pelanggan</a>
</div>
@endsection
