<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.174 3.35 1.94 3.35h14.72c1.766 0 2.806-1.85 1.94-3.35L12 2.25 2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Expired Accounts</h5>
            <div class="ms-auto">
                <button id="expiredMonthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6, 7-12)</button>
                <button id="expiredYearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="expired-accounts-chart"
                data-labels="{{ json_encode($expiredLabels) }}"
                data-active-expired-data="{{ json_encode($expiredActiveAccountsData) }}"
                data-demo-expired-data="{{ json_encode($expiredDemoAccountsData) }}"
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
    var canvas = document.getElementById('expired-accounts-chart');
    if (canvas) {
        // Retrieve full year data from data attributes (now from component)
        const allExpiredLabels = JSON.parse(canvas.dataset.labels);
        const allExpiredActiveData = JSON.parse(canvas.dataset.activeExpiredData);
        const allExpiredDemoData = JSON.parse(canvas.dataset.demoExpiredData);

        // Define color variables (now from component)
        const primaryColor = canvas.dataset.primaryColor;
        const secondaryColor = canvas.dataset.secondaryColor;
        const lightPrimaryColor = canvas.dataset.lightPrimaryColor; // Will be the specific green
        const lightSecondaryColor = canvas.dataset.lightSecondaryColor; // Will be the lighter green

        // Slice data for 6-month views
        const janToJunLabelsExpired = allExpiredLabels.slice(0, 6);
        const janToJunActiveExpired = allExpiredActiveData.slice(0, 6);
        const janToJunDemoExpired = allExpiredDemoData.slice(0, 6);

        const julToDecLabelsExpired = allExpiredLabels.slice(6, 12);
        const julToDecActiveExpired = allExpiredActiveData.slice(6, 12);
        const julToDecDemoExpired = allExpiredDemoData.slice(6, 12);

        // State variables
        let currentExpiredView = 'jan-jun'; // Initial view
        let expiredAccountsChartInstance; // To hold the chart instance

        // Function to update chart data
        function updateExpiredChart(labels, activeData, demoData) {
            expiredAccountsChartInstance.data.labels = labels;
            expiredAccountsChartInstance.data.datasets[0].data = activeData;
            expiredAccountsChartInstance.data.datasets[1].data = demoData;
            expiredAccountsChartInstance.update();
        }

        // Initialize the chart with Jan-Jun data
        var ctx = canvas.getContext('2d');
        expiredAccountsChartInstance = new Chart(ctx, {
            type: 'line', 
            data: {
                labels: janToJunLabelsExpired, // Start with Jan-Jun
                datasets: [
                    {
                        label: 'Active Expired',
                        data: janToJunActiveExpired,
                        backgroundColor: lightPrimaryColor, // Uses the green from component
                        // borderColor: primaryColor, // REMOVED BORDER COLOR
                        borderWidth: 0, // Set to 0 to ensure no border
                        borderRadius: 5,
                        categoryPercentage: 0.8,
                        barPercentage: 0.9
                    },
                    {
                        label: 'Demo Expired',
                        data: janToJunDemoExpired,
                        backgroundColor: lightSecondaryColor, // Uses the lighter green from component
                        // borderColor: secondaryColor, // REMOVED BORDER COLOR
                        borderWidth: 0, // Set to 0 to ensure no border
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
                        display: true, // Display legend for two datasets
                        position: 'top',
                        labels: {
                            color: '#6c757d',
                            font: {
                                family: 'Poppins',
                                size: 12
                            },
                            boxWidth: 20,
                            boxHeight: 10
                            // Legend box color will default to backgroundColor if borderColor is absent.
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (context.parsed.y !== null) { // For vertical bar chart, y-axis is value
                                    label += ': ' + context.parsed.y;
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: { // Category axis (labels - months)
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
                    y: { // Value axis (numbers)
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

        // Event Listeners for buttons
        const expiredMonthToggleBtn = document.getElementById('expiredMonthToggleBtn');
        const expiredYearViewBtn = document.getElementById('expiredYearViewBtn');

        expiredMonthToggleBtn.addEventListener('click', function() {
            if (currentExpiredView === 'jan-jun' || currentExpiredView === 'full-year') {
                updateExpiredChart(julToDecLabelsExpired, julToDecActiveExpired, julToDecDemoExpired);
                currentExpiredView = 'jul-dec';
                expiredMonthToggleBtn.textContent = '6 Months (7-12)'; // Update button text for next click
            } else { // currentExpiredView is 'jul-dec'
                updateExpiredChart(janToJunLabelsExpired, janToJunActiveExpired, janToJunDemoExpired);
                currentExpiredView = 'jan-jun';
                expiredMonthToggleBtn.textContent = '6 Months (1-6)'; // Update button text for next click
            }
            // Update active button styling
            expiredMonthToggleBtn.classList.add('active');
            expiredYearViewBtn.classList.remove('active');
        });

        expiredYearViewBtn.addEventListener('click', function() {
            updateExpiredChart(allExpiredLabels, allExpiredActiveData, allExpiredDemoData);
            currentExpiredView = 'full-year'; // Set state to full year
            expiredMonthToggleBtn.textContent = '6 Months (1-6, 7-12)'; // Reset button text when year is selected
            // Update active button styling
            expiredYearViewBtn.classList.add('active');
            expiredMonthToggleBtn.classList.remove('active');
        });
    }
});
</script>