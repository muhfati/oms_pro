<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Payroll Trends</h5>
            <div class="ms-auto">
                {{-- Toggle buttons for 6 Months / Year view --}}
                <button id="payrollMonthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6, 7-12)</button>
                <button id="payrollYearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="payroll-trend-chart"
                data-labels="{{ json_encode($labels) }}"
                data-total-payroll-data="{{ json_encode($totalPayrollData) }}"
                data-advance-salary-data="{{ json_encode($advanceSalaryData) }}"
                data-primary-color="{{ $primaryColor }}"
                data-secondary-color="{{ $secondaryColor }}"
                data-gradient-start-total="{{ $gradientStartColorTotal }}"
                data-gradient-end-total="{{ $gradientEndColorTotal }}"
                data-gradient-start-advance="{{ $gradientStartColorAdvance }}"
                data-gradient-end-advance="{{ $gradientEndColorAdvance }}">
            </canvas>
        </div>
    </div>
</div>

{{-- Ensure Chart.js is loaded before this script --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var canvas = document.getElementById('payroll-trend-chart');
    if (canvas) {
        // Retrieve full year data from data attributes
        const allLabels = JSON.parse(canvas.dataset.labels);
        const allTotalPayrollData = JSON.parse(canvas.dataset.totalPayrollData);
        const allAdvanceSalaryData = JSON.parse(canvas.dataset.advanceSalaryData);

        // Define color variables
        const primaryColor = canvas.dataset.primaryColor;
        const secondaryColor = canvas.dataset.secondaryColor;

        const gradientStartTotal = canvas.dataset.gradientStartTotal;
        const gradientEndTotal = canvas.dataset.gradientEndTotal;
        const gradientStartAdvance = canvas.dataset.gradientStartAdvance;
        const gradientEndAdvance = canvas.dataset.gradientEndAdvance;


        // Slice data for 6-month views
        const janToJunLabels = allLabels.slice(0, 6);
        const janToJunTotalPayrollData = allTotalPayrollData.slice(0, 6);
        const janToJunAdvanceSalaryData = allAdvanceSalaryData.slice(0, 6);

        const julToDecLabels = allLabels.slice(6, 12);
        const julToDecTotalPayrollData = allTotalPayrollData.slice(6, 12);
        const julToDecAdvanceSalaryData = allAdvanceSalaryData.slice(6, 12);

        // State variables
        let currentPayrollView = 'jan-jun'; // Initial view
        let myPayrollTrendChart; // To hold the chart instance

        // Function to update chart data
        function updatePayrollChart(labels, totalData, advanceData) {
            myPayrollTrendChart.data.labels = labels;
            myPayrollTrendChart.data.datasets[0].data = totalData;
            myPayrollTrendChart.data.datasets[1].data = advanceData;
            myPayrollTrendChart.update();
        }

        var ctx = canvas.getContext('2d');

        // Create gradients for fill
        const createGradient = (chartCtx, startColor, endColor) => {
            var gradient = chartCtx.createLinearGradient(0, 0, 0, 250);
            gradient.addColorStop(0, startColor);
            gradient.addColorStop(1, endColor);
            return gradient;
        };

        // Initialize the chart with Jan-Jun data
        myPayrollTrendChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: janToJunLabels, // Start with Jan-Jun
                datasets: [
                    {
                        label: 'Total Payroll',
                        data: janToJunTotalPayrollData,
                        borderColor: primaryColor,
                        backgroundColor: createGradient(ctx, gradientStartTotal, gradientEndTotal),
                        fill: true,
                        tension: 0.4,
                        pointRadius: 3,
                        pointBackgroundColor: primaryColor,
                        pointBorderColor: '#fff',
                        pointHoverRadius: 5
                    },
                    {
                        label: 'Advance Salary',
                        data: janToJunAdvanceSalaryData,
                        borderColor: secondaryColor,
                        backgroundColor: createGradient(ctx, gradientStartAdvance, gradientEndAdvance),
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
        const payrollMonthToggleBtn = document.getElementById('payrollMonthToggleBtn');
        const payrollYearViewBtn = document.getElementById('payrollYearViewBtn');

        payrollMonthToggleBtn.addEventListener('click', function() {
            if (currentPayrollView === 'jan-jun' || currentPayrollView === 'full-year') {
                updatePayrollChart(julToDecLabels, julToDecTotalPayrollData, julToDecAdvanceSalaryData);
                currentPayrollView = 'jul-dec';
            } else { // currentPayrollView is 'jul-dec'
                updatePayrollChart(janToJunLabels, janToJunTotalPayrollData, janToJunAdvanceSalaryData);
                currentPayrollView = 'jan-jun';
            }
            // Update active button styling
            payrollMonthToggleBtn.classList.add('active');
            payrollYearViewBtn.classList.remove('active');
        });

        payrollYearViewBtn.addEventListener('click', function() {
            updatePayrollChart(allLabels, allTotalPayrollData, allAdvanceSalaryData);
            currentPayrollView = 'full-year'; // Set state to full year
            // Update active button styling
            payrollYearViewBtn.classList.add('active');
            payrollMonthToggleBtn.classList.remove('active');
        });
    }
});
</script>