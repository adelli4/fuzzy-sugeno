(function () {
    const form = document.getElementById('eligibility-form');

    if (!form) {
        return;
    }

    const feedback = document.getElementById('simulator-feedback');
    const errorBox = document.getElementById('simulator-error');
    const result = document.getElementById('simulator-result');
    const submitButton = form.querySelector('button[type="submit"]');
    const sliderPairs = [
        [document.getElementById('simulator-frequency-range'), document.getElementById('simulator-frequency')],
        [document.getElementById('simulator-spend-range'), document.getElementById('simulator-spend')],
    ];
    const numberFormat = new Intl.NumberFormat('id-ID', {
        maximumFractionDigits: 2,
    });
    let debounceTimer;
    let latestRequest = 0;

    sliderPairs.forEach(function (pair) {
        const slider = pair[0];
        const numberInput = pair[1];

        if (!slider || !numberInput) {
            return;
        }

        slider.addEventListener('input', function () {
            numberInput.value = slider.value;
            numberInput.dispatchEvent(new Event('input', { bubbles: true }));
        });
        numberInput.addEventListener('input', function () {
            if (numberInput.value !== '') {
                slider.value = numberInput.value;
            }
        });
    });

    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
        result.hidden = true;
        feedback.textContent = 'Perhitungan belum berhasil.';
        feedback.classList.remove('is-loading');
    }

    function clearError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    async function calculateEligibility() {
        if (!form.checkValidity()) {
            result.hidden = true;
            feedback.textContent = 'Lengkapi semua kolom dengan data yang valid untuk melihat estimasi.';
            feedback.classList.remove('is-loading');
            clearError();
            return;
        }

        const requestId = ++latestRequest;
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        const formData = new FormData(form);

        clearError();
        feedback.textContent = 'Menghitung berdasarkan aturan Sugeno...';
        feedback.classList.add('is-loading');
        submitButton.disabled = true;

        try {
            const response = await fetch(form.dataset.previewUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    nama: formData.get('nama'),
                    frekuensi: formData.get('frekuensi'),
                    total_belanja: formData.get('total_belanja'),
                }),
            });
            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error('Server tidak mengembalikan hasil perhitungan. Silakan coba kembali.');
            }

            const payload = await response.json();

            if (!response.ok) {
                const validationMessages = Object.values(payload.errors || {}).flat();
                throw new Error(validationMessages[0] || payload.message || 'Perhitungan tidak dapat diproses.');
            }

            if (requestId !== latestRequest) {
                return;
            }

            document.getElementById('simulator-result-name').textContent = payload.nama;
            document.getElementById('simulator-result-score').textContent = numberFormat.format(payload.skor);
            document.getElementById('simulator-result-status').textContent = payload.status;
            document.getElementById('simulator-result-discount').textContent = numberFormat.format(payload.diskon) + '%';
            result.hidden = false;
            feedback.textContent = 'Estimasi selesai. Hasil ini tidak disimpan ke riwayat keputusan.';
            feedback.classList.remove('is-loading');
        } catch (error) {
            if (requestId === latestRequest) {
                showError(error.message);
            }
        } finally {
            if (requestId === latestRequest) {
                submitButton.disabled = false;
            }
        }
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        window.clearTimeout(debounceTimer);

        if (!form.reportValidity()) {
            return;
        }

        calculateEligibility();
    });

    form.addEventListener('input', function () {
        window.clearTimeout(debounceTimer);
        latestRequest += 1;
        submitButton.disabled = false;
        clearError();

        if (!form.checkValidity()) {
            result.hidden = true;
            feedback.textContent = 'Lengkapi semua kolom dengan data yang valid untuk melihat estimasi.';
            feedback.classList.remove('is-loading');
            return;
        }

        result.hidden = true;
        feedback.textContent = 'Memperbarui estimasi...';
        debounceTimer = window.setTimeout(calculateEligibility, 350);
    });

    const dialog = document.getElementById('customer-detail');
    const detailName = document.getElementById('detail-name');
    const detailId = document.getElementById('detail-id');
    const detailAvatar = document.getElementById('detail-avatar');
    const detailSummary = document.getElementById('detail-summary');
    const detailInputs = document.getElementById('detail-inputs');
    const detailMembershipValues = document.getElementById('detail-membership-values');
    const detailRows = document.getElementById('detail-inference-rows');
    const detailNumerator = document.getElementById('detail-numerator');
    const detailDenominator = document.getElementById('detail-denominator');
    const detailWeightedAverage = document.getElementById('detail-weighted-average');

    function addDetailItem(container, label, value, className) {
        const item = document.createElement('div');
        const itemLabel = document.createElement('span');
        const itemValue = document.createElement('strong');

        item.className = className;
        itemLabel.textContent = label;
        itemValue.textContent = value;
        item.append(itemLabel, itemValue);
        container.append(item);
    }

    function openDetails(customer) {
        const calculation = customer.perhitungan;
        const storedDecision = customer.status + ' · Diskon ' + numberFormat.format(customer.diskon) + '%';
        const currentDecision = calculation.status + ' · Diskon ' + numberFormat.format(calculation.diskon) + '%';

        detailName.textContent = customer.nama;
        detailId.textContent = 'ID ' + String(customer.id).padStart(4, '0');
        detailAvatar.textContent = customer.nama.trim().charAt(0).toUpperCase();
        detailSummary.replaceChildren();
        detailInputs.replaceChildren();
        detailMembershipValues.replaceChildren();
        detailRows.replaceChildren();

        addDetailItem(detailSummary, 'Keputusan tersimpan', storedDecision, 'detail-summary__item');
        addDetailItem(detailSummary, 'Skor tersimpan', numberFormat.format(customer.skor), 'detail-summary__item');
        addDetailItem(
            detailSummary,
            'Simulasi data saat ini',
            currentDecision + ' · ' + numberFormat.format(calculation.skor),
            'detail-summary__item'
        );
        addDetailItem(detailInputs, 'Total belanja bulanan', 'Rp' + numberFormat.format(customer.total_belanja), 'detail-inputs__item');
        addDetailItem(detailInputs, 'Frekuensi transaksi bulanan', numberFormat.format(customer.frekuensi) + ' kali', 'detail-inputs__item');
        addDetailItem(detailInputs, 'Status simulasi terkini', calculation.status, 'detail-inputs__item');
        Object.entries(calculation.mu).forEach(function (group) {
            const label = group[0] === 'belanja' ? 'Belanja' : 'Frekuensi';
            const values = Object.entries(group[1])
                .map(function (membership) {
                    return membership[0] + ' ' + numberFormat.format(membership[1]);
                })
                .join(' · ');
            addDetailItem(detailMembershipValues, label, values, 'detail-summary__item');
        });
        detailNumerator.textContent = numberFormat.format(calculation.pembilang);
        detailDenominator.textContent = numberFormat.format(calculation.penyebut);
        detailWeightedAverage.textContent = numberFormat.format(calculation.diskon) + '%';

        calculation.inferensi.forEach(function (rule) {
            const row = document.createElement('tr');
            const ruleCell = document.createElement('td');
            const activationCell = document.createElement('td');
            const discountCell = document.createElement('td');

            ruleCell.textContent = rule.aturan;
            activationCell.className = 'numeric tabular-nums';
            activationCell.textContent = numberFormat.format(rule.alpha);
            discountCell.className = 'numeric tabular-nums';
            discountCell.textContent = numberFormat.format(rule.diskon) + '%';
            row.append(ruleCell, activationCell, discountCell);
            detailRows.append(row);
        });

        dialog.showModal();
    }

    document.querySelectorAll('.detail-trigger').forEach(function (button) {
        button.addEventListener('click', function () {
            openDetails(JSON.parse(button.dataset.customer));
        });
    });

    dialog.querySelectorAll('[data-close-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            dialog.close();
        });
    });

    dialog.addEventListener('click', function (event) {
        if (event.target === dialog) {
            dialog.close();
        }
    });
})();
