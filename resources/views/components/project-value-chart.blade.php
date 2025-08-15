<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/>
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Project Trend Over Value</h5>
            <div class="ms-auto">
                <button id="stackedToggleBtn" class="btn btn-sm btn-outline-secondary active" style="font-size: 0.75rem;">6 Months (1-6)</button>
                <button id="stackedFullYearBtn" class="btn btn-sm btn-outline-secondary ms-1" style="font-size: 0.75rem;">Yearly</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="stackedAreaChart"
                data-labels="{{ json_encode($labels) }}"
                data-funds="{{ json_encode($fundsData) }}"
                data-projects="{{ json_encode($projectsData) }}"
                data-primary-color="{{ $primaryColor }}"
                data-secondary-color="{{ $secondaryColor }}"
                data-light-primary="{{ $lightPrimaryColor }}"
                data-light-secondary="{{ $lightSecondaryColor }}">
            </canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const canvas = document.getElementById('stackedAreaChart');
    if (!canvas) return;

    const config = {
        type: 'line',
        data: {
            labels: JSON.parse(canvas.dataset.labels).slice(0, 6),
            datasets: [
                {
                    label: 'Funding (Tsh)',
                    data: JSON.parse(canvas.dataset.funds).slice(0, 6),
                    backgroundColor: canvas.dataset.lightPrimary,
                    borderColor: canvas.dataset.primaryColor,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: 'origin',
                    pointBackgroundColor: canvas.dataset.primaryColor,
                    pointRadius: 4
                },
                {
                    label: 'Project Count',
                    data: JSON.parse(canvas.dataset.projects).slice(0, 6),
                    backgroundColor: canvas.dataset.lightSecondary,
                    borderColor: canvas.dataset.secondaryColor,
                    borderWidth: 2,
                    tension: 0.3,
                    fill: '+1',
                    pointBackgroundColor: canvas.dataset.secondaryColor,
                    pointRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                mode: 'index',
                intersect: false
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#6c757d',
                        font: {
                            family: 'Poppins',
                            size: 12
                        },
                        usePointStyle: true
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += context.datasetIndex === 0 
                                    ? 'Tsh ' + context.parsed.y.toLocaleString() 
                                    : context.parsed.y + ' Projects';
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: {
                        color: '#6c757d',
                        font: { family: 'Poppins', size: 12 }
                    }
                },
                y: {
                    stacked: true,
                    beginAtZero: true,
                    ticks: {
                        color: '#6c757d',
                        callback: function(value) {
                            return context => context.datasetIndex === 0 
                                ? 'Tsh ' + value.toLocaleString() 
                                : value;
                        }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                }
            }
        }
    };

    const chart = new Chart(canvas, config);
    const toggleBtn = document.getElementById('stackedToggleBtn');
    const fullYearBtn = document.getElementById('stackedFullYearBtn');

    toggleBtn.addEventListener('click', function() {
        const isFirstHalf = this.textContent.includes('1-6');
        
        chart.data.labels = JSON.parse(canvas.dataset.labels).slice(isFirstHalf ? 6 : 0, isFirstHalf ? 12 : 6);
        chart.data.datasets[0].data = JSON.parse(canvas.dataset.funds).slice(isFirstHalf ? 6 : 0, isFirstHalf ? 12 : 6);
        chart.data.datasets[1].data = JSON.parse(canvas.dataset.projects).slice(isFirstHalf ? 6 : 0, isFirstHalf ? 12 : 6);
        
        this.textContent = isFirstHalf ? '6 Months (7-12)' : '6 Months (1-6)';
        this.classList.add('active');
        fullYearBtn.classList.remove('active');
        chart.update();
    });

    fullYearBtn.addEventListener('click', function() {
        chart.data.labels = JSON.parse(canvas.dataset.labels);
        chart.data.datasets[0].data = JSON.parse(canvas.dataset.funds);
        chart.data.datasets[1].data = JSON.parse(canvas.dataset.projects);
        
        toggleBtn.textContent = '6 Months (1-6)';
        this.classList.add('active');
        toggleBtn.classList.remove('active');
        chart.update();
    });
});
</script>