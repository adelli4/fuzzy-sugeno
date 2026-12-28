@extends('layout')
@section('title', 'Impor CSV - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Impor pelanggan dari CSV</h1>
    <p>CSV harus berisi 4 kolom berurutan: kode pelanggan, periode (YYYY-MM), total belanja bulanan (Rp), frekuensi transaksi bulanan. Nilai lama dalam GBP tidak dikonversi otomatis.</p>
</div>
<section class="ledger-sheet">
    @include('pelanggan._import-form')
</section>
<div class="back-link">
    <a class="button button--secondary" href="{{ route('pelanggan.index') }}">Kembali ke daftar pelanggan</a>
</div>
@endsection
