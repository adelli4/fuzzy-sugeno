@extends('layout')
@section('title', 'Pengaturan Fuzzy - Sistem Kelayakan Diskon')
@section('isi')
<div class="page-heading">
    <h1>Aturan &amp; ambang batas</h1>
    <p>Atur batas himpunan dan konstanta diskon. Perubahan berlaku untuk perhitungan berikutnya; riwayat yang sudah tersimpan tidak diubah.</p>
</div>

<section class="panel panel--spaced" aria-labelledby="fuzzy-settings-heading">
    <h2 class="panel__heading" id="fuzzy-settings-heading">Parameter Sugeno</h2>
    <form method="post" action="{{ route('pengaturan.update') }}" class="form-grid fuzzy-settings-form">
        @csrf
        @method('PUT')
        <fieldset class="settings-fieldset">
            <legend>Frekuensi transaksi per bulan</legend>
            <div class="settings-fieldset__fields">
                <div class="field">
                    <label for="frekuensi_min">Batas jarang / sedang</label>
                    <input id="frekuensi_min" name="frekuensi_min" type="number" min="0" max="99999"
                           value="{{ old('frekuensi_min', $pengaturan->frekuensi_min) }}" required>
                </div>
                <div class="field">
                    <label for="frekuensi_mid">Puncak sedang</label>
                    <input id="frekuensi_mid" name="frekuensi_mid" type="number" min="1" max="99999"
                           value="{{ old('frekuensi_mid', $pengaturan->frekuensi_mid) }}" required>
                </div>
                <div class="field">
                    <label for="frekuensi_max">Batas sedang / sering</label>
                    <input id="frekuensi_max" name="frekuensi_max" type="number" min="2" max="100000"
                           value="{{ old('frekuensi_max', $pengaturan->frekuensi_max) }}" required>
                </div>
            </div>
        </fieldset>
        <fieldset class="settings-fieldset">
            <legend>Total belanja bulanan (Rupiah)</legend>
            <div class="settings-fieldset__fields">
                <div class="field">
                    <label for="belanja_min">Batas rendah / menengah</label>
                    <input id="belanja_min" name="belanja_min" type="number" min="0" step="1000"
                           value="{{ old('belanja_min', (int) $pengaturan->belanja_min) }}" required>
                </div>
                <div class="field">
                    <label for="belanja_mid">Puncak menengah</label>
                    <input id="belanja_mid" name="belanja_mid" type="number" min="1" step="1000"
                           value="{{ old('belanja_mid', (int) $pengaturan->belanja_mid) }}" required>
                </div>
                <div class="field">
                    <label for="belanja_max">Batas menengah / tinggi</label>
                    <input id="belanja_max" name="belanja_max" type="number" min="2" step="1000"
                           value="{{ old('belanja_max', (int) $pengaturan->belanja_max) }}" required>
                </div>
            </div>
        </fieldset>
        <fieldset class="settings-fieldset">
            <legend>Konstanta diskon Sugeno</legend>
            <div class="settings-fieldset__fields settings-fieldset__fields--discount">
                @foreach (['diskon_z0' => 'Tidak layak (Z0)', 'diskon_z1' => 'Reguler (Z1)', 'diskon_z2' => 'Khusus (Z2)', 'diskon_z3' => 'VIP (Z3)'] as $field => $label)
                    <div class="field">
                        <label for="{{ $field }}">{{ $label }}</label>
                        <div class="input-with-suffix">
                            <input id="{{ $field }}" name="{{ $field }}" type="number" min="0" max="100" step="1"
                                   value="{{ old($field, $pengaturan->{$field}) }}" @if ($field === 'diskon_z0') readonly @endif required>
                            <span>%</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </fieldset>
        <div class="form-actions">
            <button class="button" type="submit">Simpan parameter</button>
        </div>
    </form>
</section>

<div class="settings-grid">
    @foreach ($himpunan as $kelompok)
        <section class="panel">
            <h2 class="panel__heading">{{ $kelompok['nama'] }}</h2>
            <div class="table-wrap">
                <table class="data-table membership-table">
                    <thead>
                        <tr><th scope="col">Himpunan</th><th scope="col">a</th><th scope="col">b</th><th scope="col">c</th><th scope="col">d</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($kelompok['fungsi'] as $nama => $parameter)
                            <tr>
                                <th scope="row">{{ $kelompok['label'][$nama] }}</th>
                                @foreach ($parameter as $nilai)
                                    <td>
                                        @if (is_infinite($nilai))
                                            {{ $nilai < 0 ? '-∞' : '∞' }}
                                        @else
                                            {{ number_format($nilai, 2, ',', '.') }}
                                        @endif
                                    </td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
    @endforeach
</div>

<section class="panel panel--spaced">
    <h2 class="panel__heading">Basis aturan Sugeno</h2>
    <p class="panel-copy">Baris menunjukkan kategori total belanja dan kolom menunjukkan frekuensi transaksi. Setiap sel adalah output tetap untuk aturan IF belanja AND frekuensi THEN diskon.</p>
    <div class="table-wrap">
        <table class="data-table rule-matrix">
            <caption class="visually-hidden">Matriks output diskon berdasarkan kategori belanja dan frekuensi transaksi</caption>
            <thead>
                <tr>
                    <th scope="col">Belanja / Frekuensi</th>
                    @foreach ($kategoriFrekuensi as $labelFrekuensi)
                        <th scope="col">{{ $labelFrekuensi }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($kategoriBelanja as $kondisiBelanja => $labelBelanja)
                    <tr>
                        <th scope="row">{{ $labelBelanja }}</th>
                        @foreach ($kategoriFrekuensi as $kondisiFrekuensi => $labelFrekuensi)
                            @php
                                $aturanSel = $aturanByCombination->get($kondisiBelanja.'|'.$kondisiFrekuensi);
                                $diskonSel = $aturanSel ? (int) $aturanSel->hasil_diskon : null;
                                $labelDiskon = $kategoriDiskon[$diskonSel] ?? 'Tidak tersedia';
                            @endphp
                            <td>
                                @if ($aturanSel)
                                    <span class="rule-matrix__cell">
                                        <strong @class([
                                            'rule-matrix__output',
                                            'rule-matrix__output--none' => $diskonSel === (int) $pengaturan->diskon_z0,
                                            'rule-matrix__output--standard' => $diskonSel === (int) $pengaturan->diskon_z1,
                                            'rule-matrix__output--top' => $diskonSel >= (int) $pengaturan->diskon_z2,
                                        ])>{{ $labelDiskon }}</strong>
                                        <small>{{ $diskonSel }}% · R{{ $aturanSel->id }}</small>
                                    </span>
                                @else
                                    <span>Aturan belum tersedia</span>
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>

<section class="panel panel--spaced" aria-labelledby="score-thresholds-heading">
    <h2 class="panel__heading" id="score-thresholds-heading">Konversi hasil Sugeno ke status promo</h2>
    <p class="panel-copy">Hasil rata-rata berbobot adalah rekomendasi diskon langsung. Promo dinyatakan layak jika hasilnya minimal 5%.</p>
    <div class="table-wrap">
        <table class="data-table">
            <thead><tr><th scope="col">Rentang hasil Sugeno</th><th scope="col">Status</th><th scope="col" class="numeric">Rekomendasi diskon</th></tr></thead>
            <tbody>
                <tr><td>&lt; 5%</td><td>Belum layak promo</td><td class="numeric">Hasil Sugeno (&lt; 5%)</td></tr>
                <tr><td>≥ 5%</td><td>Layak mendapatkan promo</td><td class="numeric">Hasil Sugeno (≥ 5%)</td></tr>
            </tbody>
        </table>
    </div>
</section>
@endsection
