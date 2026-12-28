<form id="csv-import-form" method="post" action="{{ route('pelanggan.impor') }}" enctype="multipart/form-data" class="form-grid form-grid--single">
    @csrf
    <div class="field">
        <label for="berkas">Berkas CSV (maks. 2 MB)</label>
        <input id="berkas" type="file" name="berkas" accept=".csv,.txt" required aria-describedby="csv-file-help csv-preview-error">
    </div>
    <p id="csv-file-help" class="form-note">Kolom berurutan: kode pelanggan, periode (YYYY-MM), total belanja bulanan (Rp), frekuensi bulanan. Setiap baris valid menghasilkan keputusan baru; nilai GBP lama tidak dikonversi otomatis.</p>
    <p id="csv-preview-error" class="notice notice--error csv-preview-error" role="alert" hidden></p>
    <section id="csv-preview" class="csv-preview" aria-labelledby="csv-preview-heading" aria-live="polite" hidden>
        <div class="csv-preview__heading">
            <h2 id="csv-preview-heading">Pratinjau CSV</h2>
            <p id="csv-preview-summary" class="form-note"></p>
        </div>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr id="csv-preview-columns"></tr>
                </thead>
                <tbody id="csv-preview-rows"></tbody>
            </table>
        </div>
        <p class="form-note">Pratinjau menampilkan maksimal 10 baris pertama. Data tetap diperiksa kembali saat impor.</p>
    </section>
    <div class="action-group">
        <button id="import-submit" class="button" type="submit" hidden disabled>Impor dan hitung</button>
        <a class="button button--secondary" href="{{ route('pelanggan.index') }}">Batal</a>
    </div>
</form>
<noscript>
    <p class="notice notice--error">Aktifkan JavaScript untuk melihat pratinjau CSV sebelum impor.</p>
</noscript>

<script>
    (() => {
        const fileInput = document.getElementById('berkas');
        const preview = document.getElementById('csv-preview');
        const previewError = document.getElementById('csv-preview-error');
        const previewSummary = document.getElementById('csv-preview-summary');
        const previewColumns = document.getElementById('csv-preview-columns');
        const previewRows = document.getElementById('csv-preview-rows');
        const importButton = document.getElementById('import-submit');

        const parseCsv = (text) => {
            const rows = [];
            let row = [];
            let field = '';
            let quoted = false;

            text = text.replace(/^\uFEFF/, '');

            for (let index = 0; index < text.length; index++) {
                const character = text[index];

                if (quoted) {
                    if (character === '"' && text[index + 1] === '"') {
                        field += '"';
                        index++;
                    } else if (character === '"') {
                        quoted = false;
                    } else {
                        field += character;
                    }

                    continue;
                }

                if (character === '"' && field === '') {
                    quoted = true;
                } else if (character === ',') {
                    row.push(field);
                    field = '';
                } else if (character === '\n' || character === '\r') {
                    if (character === '\r' && text[index + 1] === '\n') {
                        index++;
                    }

                    row.push(field);
                    if (row.some((value) => value.trim() !== '')) {
                        rows.push(row);
                    }
                    row = [];
                    field = '';
                } else {
                    field += character;
                }
            }

            if (quoted) {
                throw new Error('CSV memiliki tanda kutip yang tidak berpasangan.');
            }

            if (field !== '' || row.length > 0) {
                row.push(field);
                if (row.some((value) => value.trim() !== '')) {
                    rows.push(row);
                }
            }

            return rows;
        };

        const showError = (message) => {
            previewError.textContent = message;
            previewError.hidden = false;
        };

        fileInput.addEventListener('change', () => {
            preview.hidden = true;
            previewError.hidden = true;
            previewSummary.textContent = '';
            previewColumns.replaceChildren();
            previewRows.replaceChildren();
            importButton.hidden = true;
            importButton.disabled = true;

            const file = fileInput.files[0];
            if (!file) {
                return;
            }

            if (!/\.(csv|txt)$/i.test(file.name)) {
                showError('Pilih berkas dengan format CSV atau TXT.');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                showError('Ukuran berkas melebihi batas 2 MB.');
                return;
            }

            const reader = new FileReader();
            reader.onerror = () => showError('Berkas tidak dapat dibaca. Coba pilih kembali.');
            reader.onload = () => {
                try {
                    const records = parseCsv(String(reader.result ?? ''));
                    if (records.length === 0) {
                        throw new Error('CSV tidak berisi baris header.');
                    }

                    const headers = records[0];
                    const dataRows = records.slice(1);
                    if (dataRows.length === 0) {
                        throw new Error('CSV belum memiliki baris data setelah header.');
                    }

                    for (let column = 0; column < 4; column++) {
                        const heading = document.createElement('th');
                        heading.scope = 'col';
                        heading.textContent = headers[column]?.trim() || `Kolom ${column + 1}`;
                        previewColumns.appendChild(heading);
                    }

                    dataRows.slice(0, 10).forEach((values) => {
                        const rowElement = document.createElement('tr');
                        for (let column = 0; column < 4; column++) {
                            const cell = document.createElement('td');
                            cell.textContent = values[column] ?? '';
                            rowElement.appendChild(cell);
                        }
                        previewRows.appendChild(rowElement);
                    });

                    previewSummary.textContent = `Menampilkan ${Math.min(dataRows.length, 10)} dari ${dataRows.length} baris data.`;
                    preview.hidden = false;
                    importButton.hidden = false;
                    importButton.disabled = false;
                } catch (error) {
                    showError(error instanceof Error ? error.message : 'CSV tidak dapat dipratinjau.');
                }
            };
            reader.readAsText(file);
        });
    })();
</script>
