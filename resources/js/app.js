const promotionChart = document.getElementById('promotion-distribution-chart');

if (promotionChart) {
    import('chart.js/auto').then(({ default: Chart }) => {
        const labels = JSON.parse(promotionChart.dataset.labels || '[]');
        const values = JSON.parse(promotionChart.dataset.values || '[]');

        new Chart(promotionChart, {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Pelanggan',
                    data: values,
                    backgroundColor: ['#94a3b8', '#10b981', '#0d9488', '#064e3b'],
                    borderRadius: 2,
                    maxBarThickness: 48,
                }],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    x: {
                        grid: { display: false },
                        ticks: { color: '#475569' },
                    },
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0, color: '#64748b' },
                        grid: { color: '#e2e8f0' },
                    },
                },
            },
        });
    });
}
