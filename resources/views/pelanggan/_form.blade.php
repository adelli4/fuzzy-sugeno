<form method="post" action="{{ $pelanggan ? route('pelanggan.update', $pelanggan) : route('pelanggan.store') }}" class="form-grid">
    @csrf
    @if ($pelanggan)
        @method('PUT')
    @endif
    <div class="field">
        <label for="nama">Kode pelanggan</label>
        <input id="nama" name="nama" type="text" value="{{ old('nama', $pelanggan?->nama) }}" maxlength="100" required>
    </div>
    <div class="field">
        <label for="no_wa">Nomor WhatsApp</label>
        <input id="no_wa" name="no_wa" type="tel" inputmode="tel" autocomplete="tel"
               value="{{ old('no_wa', $pelanggan?->no_wa) }}" maxlength="24" placeholder="+62 812 3456 7890">
    </div>
    <div class="field">
        <label for="periode">Bulan data</label>
        <input id="periode" name="periode" type="month"
               value="{{ old('periode', $pelanggan?->periode ?? now()->format('Y-m')) }}" required>
    </div>
    <div class="field">
        <label for="total_belanja">Total belanja bulan tersebut (Rp)</label>
        <input id="total_belanja" name="total_belanja" type="number" step="1" min="0"
               value="{{ old('total_belanja', $pelanggan?->total_belanja) }}" required>
    </div>
    <div class="field">
        <label for="frekuensi">Frekuensi transaksi bulan tersebut</label>
        <input id="frekuensi" name="frekuensi" type="number" min="0" max="100000"
               value="{{ old('frekuensi', $pelanggan?->frekuensi) }}" required>
    </div>
    <div class="form-actions">
        <button class="button" type="submit">{{ $pelanggan ? 'Simpan perubahan' : 'Simpan pelanggan' }}</button>
    </div>
</form>
