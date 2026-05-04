import Chart from 'chart.js/auto';

const chartTheme = {
    navy: '#001f3f',
    emerald: '#10b981',
    red: '#ef4444',
    orange: '#f59e0b',
    slate: ['#001f3f', '#1e293b', '#334155', '#475569', '#64748b'],
    font: 'Inter, sans-serif'
};

const formatLabel = (str) => {
    if (!str) return '';
    return str.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
};

const commonOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: {
            position: 'bottom',
            labels: {
                padding: 20,
                usePointStyle: true,
                font: { family: chartTheme.font, weight: 'bold', size: 11 }
            }
        },
        tooltip: {
            backgroundColor: chartTheme.navy,
            padding: 12,
            titleFont: { weight: 'bold' },
            bodyFont: { weight: 'medium' },
            displayColors: false,
            callbacks: {
                title: () => '',
                label: function(context) {
                    let label = context.label || '';
                    
                    label = formatLabel(label);

                    let value = context.parsed;
                    if (typeof value === 'object') {
                        value = value.x !== undefined ? value.x : value.y;
                    }

                    const dataset = context.dataset.data;
                    const total = dataset.reduce((acc, curr) => {
                        const val = typeof curr === 'object' ? (curr.x || curr.y || 0) : curr;
                        return acc + val;
                    }, 0);
                    
                    const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                    
                    const unit = context.chart.canvas.id.includes('Motors') ? ' Unit' : ' Kali';
                    
                    return `${label}: ${value}${unit} (${percentage}%)`;
                }
            }
        }
    }
};

export const initOrderCharts = () => {
    const motorsCtx = document.getElementById('topMotorsChart');
    if (motorsCtx) {
        const labels = JSON.parse(motorsCtx.dataset.labels || '[]');
        const values = JSON.parse(motorsCtx.dataset.values || '[]');

        new Chart(motorsCtx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Unit Terjual',
                    data: values,
                    backgroundColor: chartTheme.navy,
                    borderRadius: 4,
                    barThickness: 25
                }]
            },
            options: {
                ...commonOptions,
                indexAxis: 'y',
                plugins: {
                    ...commonOptions.plugins,
                    legend: { display: false }
                },
                scales: {
                    x: { 
                        grid: { display: false }, 
                        ticks: { 
                            font: { weight: 'bold' },
                            stepSize: 1,
                            precision: 0
                        } 
                    },
                    y: { grid: { display: false }, ticks: { font: { weight: 'bold' } } }
                }
            }
        });
    }

    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        const labels = JSON.parse(statusCtx.dataset.labels || '[]').map(formatLabel);
        const values = JSON.parse(statusCtx.dataset.values || '[]');

        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [chartTheme.emerald, chartTheme.red, chartTheme.orange, '#cbd5e1'],
                    borderWidth: 0
                }]
            },
            options: {
                ...commonOptions,
                cutout: '70%'
            }
        });
    }
};

export const initKreditCharts = () => {
    const ratioCtx = document.getElementById('creditRatioChart');
    if (ratioCtx) {
        const labels = JSON.parse(ratioCtx.dataset.labels || '[]').map(formatLabel);
        const values = JSON.parse(ratioCtx.dataset.values || '[]');

        new Chart(ratioCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: [chartTheme.emerald, chartTheme.red, chartTheme.orange],
                    borderWidth: 0
                }]
            },
            options: {
                ...commonOptions,
                cutout: '70%',
                plugins: {
                    ...commonOptions.plugins,
                    legend: { position: 'right' }
                }
            }
        });
    }
};

export const initPaymentCharts = () => {
    const methodsCtx = document.getElementById('methodsChart');
    if (methodsCtx) {
        const labels = JSON.parse(methodsCtx.dataset.labels || '[]');
        const values = JSON.parse(methodsCtx.dataset.values || '[]');

        new Chart(methodsCtx, {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    data: values,
                    backgroundColor: chartTheme.slate,
                    borderWidth: 0
                }]
            },
            options: {
                ...commonOptions,
                cutout: '70%'
            }
        });
    }

    const trendCtx = document.getElementById('revenueTrendChart');
    if (trendCtx) {
        const labels = JSON.parse(trendCtx.dataset.labels || '[]');
        const values = JSON.parse(trendCtx.dataset.values || '[]').map(v => Math.round(v));

        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Pendapatan',
                    data: values,
                    borderColor: chartTheme.navy,
                    backgroundColor: 'rgba(0, 31, 63, 0.1)',
                    fill: true,
                    tension: 0.4,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointBackgroundColor: chartTheme.navy
                }]
            },
            options: {
                ...commonOptions,
                interaction: {
                    intersect: false,
                    mode: 'index',
                },
                plugins: {
                    ...commonOptions.plugins,
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5] },
                        ticks: {
                            callback: (val) => 'Rp ' + Math.round(val / 1000000) + 'jt'
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }
};

export const initReports = () => {
    initOrderCharts();
    initKreditCharts();
    initPaymentCharts();
    initReportDownload();
};

const initReportDownload = () => {
    document.querySelectorAll('.download-report').forEach(btn => {
        btn.addEventListener('click', async (e) => {
            e.preventDefault();
            const url = btn.dataset.url;
            const count = parseInt(btn.dataset.count || 0);

            if (count === 0) {
                RidePayAlert.error('Tidak dapat mengunduh laporan karena tidak ada data pada periode ini');
                return;
            }

            RidePayAlert.loading('Menyiapkan laporan PDF...');

            try {
                const response = await fetch(url);
                if (!response.ok) throw new Error('Gagal mengunduh file');

                const blob = await response.blob();
                const downloadUrl = window.URL.createObjectURL(blob);
                const a = document.createElement('a');
                
                const contentDisposition = response.headers.get('Content-Disposition');
                let filename = `Laporan-${new Date().toLocaleDateString('id-ID').replace(/\//g, '-')}.pdf`;
                if (contentDisposition && contentDisposition.includes('filename=')) {
                    filename = contentDisposition.split('filename=')[1].replace(/["']/g, '');
                }

                a.href = downloadUrl;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                window.URL.revokeObjectURL(downloadUrl);
                a.remove();

                RidePayAlert.success('Laporan PDF berhasil diunduh');
            } catch (error) {
                console.error(error);
                RidePayAlert.error('Terjadi kesalahan saat mengunduh laporan');
            }
        });
    });
};

window.initReports = initReports;
