<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Asset Value Over Time</h5>
            <div class="ms-auto">
                {{-- Added IDs for JavaScript targeting and initial active class --}}
                <button id="assetMonthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6, 7-12)</button>
                <button id="assetYearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="asset-value-chart"
                data-labels="{{ json_encode($labels) }}"
                data-digital-asset-data="{{ json_encode($digitalAssetData) }}"
                data-physical-asset-data="{{ json_encode($physicalAssetData) }}"
                data-primary-color="{{ $primaryColor }}"
                data-secondary-color="{{ $secondaryColor }}"
                data-light-primary-color="{{ $lightPrimaryColor }}"
                data-light-secondary-color="{{ $lightSecondaryColor }}"
                data-gradient-start-digital="{{ $gradientStartColorDigital }}"
                data-gradient-end-digital="{{ $gradientEndColorDigital }}"
                data-gradient-start-physical="{{ $gradientStartColorPhysical }}"
                data-gradient-end-physical="{{ $gradientEndColorPhysical }}">
            </canvas>
        </div>
    </div>
</div>

{{-- Ensure Chart.js is loaded before this script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
<script>
document.addEventListener('DOMContentLoaded', function() {
    var canvas = document.getElementById('asset-value-chart');
    if (canvas) {
        // Retrieve full year data from data attributes
        const allLabels = JSON.parse(canvas.dataset.labels);
        const allDigitalAssetData = JSON.parse(canvas.dataset.digitalAssetData);
        const allPhysicalAssetData = JSON.parse(canvas.dataset.physicalAssetData);

        // Define color variables
        const primaryColor = canvas.dataset.primaryColor;
        const secondaryColor = canvas.dataset.secondaryColor;
        const gradientStartDigital = canvas.dataset.gradientStartDigital;
        const gradientEndDigital = canvas.dataset.gradientEndDigital;
        const gradientStartPhysical = canvas.dataset.gradientStartPhysical;
        const gradientEndPhysical = canvas.dataset.gradientEndPhysical;

        // Slice data for 6-month views
        const janToJunLabels = allLabels.slice(0, 6);
        const janToJunDigitalAssetData = allDigitalAssetData.slice(0, 6);
        const janToJunPhysicalAssetData = allPhysicalAssetData.slice(0, 6);

        const julToDecLabels = allLabels.slice(6, 12);
        const julToDecDigitalAssetData = allDigitalAssetData.slice(6, 12);
        const julToDecPhysicalAssetData = allPhysicalAssetData.slice(6, 12);

        // State variables
        let currentAssetView = 'jan-jun'; // Initial view
        let myAssetChart; // To hold the chart instance

        // Function to update chart data
        function updateAssetChart(labels, digitalData, physicalData) {
            myAssetChart.data.labels = labels;
            myAssetChart.data.datasets[0].data = digitalData;
            myAssetChart.data.datasets[1].data = physicalData;
            myAssetChart.update();
        }

        var ctx = canvas.getContext('2d');

        // Create gradients for fill (these need to be defined inside the chart initialization
        // or a function that creates them, so they have access to ctx)
        const createDigitalGradient = (chartCtx) => {
            var gradient = chartCtx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, gradientStartDigital);
            gradient.addColorStop(1, gradientEndDigital);
            return gradient;
        };

        const createPhysicalGradient = (chartCtx) => {
            var gradient = chartCtx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, gradientStartPhysical);
            gradient.addColorStop(1, gradientEndPhysical);
            return gradient;
        };

        // Initialize the chart with Jan-Jun data
        myAssetChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: janToJunLabels, // Start with Jan-Jun
                datasets: [
                    {
                        label: 'Digital Assets',
                        data: janToJunDigitalAssetData,
                        borderColor: primaryColor,
                        backgroundColor: createDigitalGradient(ctx), // Apply gradient fill
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Physical Assets',
                        data: janToJunPhysicalAssetData,
                        borderColor: secondaryColor,
                        backgroundColor: createPhysicalGradient(ctx), // Apply gradient fill
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: secondaryColor,
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#6c757d',
                            font: {
                                family: 'Poppins',
                                size: 12
                            }
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    // Modified: Added '/=' after toLocaleString()
                                    label += 'TSh ' + context.parsed.y.toLocaleString() + '/='; 
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: '#6c757d',
                            font: {
                                family: 'Poppins',
                                size: 12
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#6c757d',
                            font: {
                                family: 'Poppins',
                                size: 12
                            },
                            callback: function(value, index, ticks) {
                                // Modified: Added '/=' after toLocaleString()
                                return 'TSh ' + value.toLocaleString() + '/='; // Format Y-axis labels as currency
                            }
                        },
                        grid: {
                            color: '#eee',
                            borderDash: [2]
                        }
                    }
                }
            }
        });

        // Event Listeners for buttons
        const assetMonthToggleBtn = document.getElementById('assetMonthToggleBtn');
        const assetYearViewBtn = document.getElementById('assetYearViewBtn');

        assetMonthToggleBtn.addEventListener('click', function() {
            if (currentAssetView === 'jan-jun' || currentAssetView === 'full-year') {
                updateAssetChart(julToDecLabels, julToDecDigitalAssetData, julToDecPhysicalAssetData);
                currentAssetView = 'jul-dec';
            } else { // currentAssetView is 'jul-dec'
                updateAssetChart(janToJunLabels, janToJunDigitalAssetData, janToJunPhysicalAssetData);
                currentAssetView = 'jan-jun';
            }
            // Update active button styling
            assetMonthToggleBtn.classList.add('active');
            assetYearViewBtn.classList.remove('active');
        });

        assetYearViewBtn.addEventListener('click', function() {
            updateAssetChart(allLabels, allDigitalAssetData, allPhysicalAssetData);
            currentAssetView = 'full-year'; // Set state to full year
            // Update active button styling
            assetYearViewBtn.classList.add('active');
            assetMonthToggleBtn.classList.remove('active');
        });
    }
});
</script>