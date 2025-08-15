<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                {{-- Icon for Asset Distribution --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Asset Distribution</h5>
            <div class="ms-auto">
                <button id="assetMonthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6)</button>
                <button id="assetYearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="asset-distribution-chart"
                data-labels="{{ json_encode($labels) }}"
                data-physical-assets-data="{{ json_encode($physicalAssetsData) }}"
                data-digital-assets-data="{{ json_encode($digitalAssetsData) }}"
                data-primary-color="{{ $primaryColor }}"
                data-secondary-color="{{ $secondaryColor }}"
                data-light-primary-color="{{ $lightPrimaryColor }}"
                data-light-secondary-color="{{ $lightSecondaryColor }}">
            </canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var canvas = document.getElementById('asset-distribution-chart');
    if (canvas) {
        const allLabels = JSON.parse(canvas.dataset.labels);
        const allPhysicalAssetsData = JSON.parse(canvas.dataset.physicalAssetsData);
        const allDigitalAssetsData = JSON.parse(canvas.dataset.digitalAssetsData);

        const lightPrimaryColor = canvas.dataset.lightPrimaryColor;
        const lightSecondaryColor = canvas.dataset.lightSecondaryColor;

        const janToJunLabels = allLabels.slice(0, 6);
        const janToJunPhysicalAssets = allPhysicalAssetsData.slice(0, 6);
        const janToJunDigitalAssets = allDigitalAssetsData.slice(0, 6);

        const julToDecLabels = allLabels.slice(6, 12);
        const julToDecPhysicalAssets = allPhysicalAssetsData.slice(6, 12);
        const julToDecDigitalAssets = allDigitalAssetsData.slice(6, 12);

        let currentAssetView = 'jan-jun';
        let myAssetChart;

        function updateAssetChart(labels, physicalData, digitalData) {
            myAssetChart.data.labels = labels;
            myAssetChart.data.datasets[0].data = physicalData;
            myAssetChart.data.datasets[1].data = digitalData;
            myAssetChart.update();
        }

        var ctx = canvas.getContext('2d');
        myAssetChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: janToJunLabels,
                datasets: [
                    {
                        label: 'Physical Assets',
                        data: janToJunPhysicalAssets,
                        backgroundColor: lightPrimaryColor,
                        borderWidth: 0,
                        borderRadius: 5,
                        categoryPercentage: 0.8,
                        barPercentage: 0.9
                    },
                    {
                        label: 'Digital Assets',
                        data: janToJunDigitalAssets,
                        backgroundColor: lightSecondaryColor,
                        borderWidth: 0,
                        borderRadius: 5,
                        categoryPercentage: 0.8,
                        barPercentage: 0.9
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
                            },
                            boxWidth: 20,
                            boxHeight: 10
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
                                    label += context.parsed.y + ' Assets';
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
                            precision: 0,
                            color: '#6c757d',
                            font: {
                                family: 'Poppins',
                                size: 12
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

        const assetMonthToggleBtn = document.getElementById('assetMonthToggleBtn');
        const assetYearViewBtn = document.getElementById('assetYearViewBtn');

        assetMonthToggleBtn.addEventListener('click', function() {
            if (currentAssetView === 'jan-jun' || currentAssetView === 'full-year') {
                updateAssetChart(julToDecLabels, julToDecPhysicalAssets, julToDecDigitalAssets);
                currentAssetView = 'jul-dec';
                this.textContent = '6 Months (7-12)';
            } else {
                updateAssetChart(janToJunLabels, janToJunPhysicalAssets, janToJunDigitalAssets);
                currentAssetView = 'jan-jun';
                this.textContent = '6 Months (1-6)';
            }
            assetMonthToggleBtn.classList.add('active');
            assetYearViewBtn.classList.remove('active');
        });

        assetYearViewBtn.addEventListener('click', function() {
            updateAssetChart(allLabels, allPhysicalAssetsData, allDigitalAssetsData);
            currentAssetView = 'full-year';
            assetMonthToggleBtn.textContent = '6 Months (1-6)';
            assetYearViewBtn.classList.add('active');
            assetMonthToggleBtn.classList.remove('active');
        });
    }
});
</script>