<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">User Acquisitions</h5>
            <div class="ms-auto">
                <button id="monthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6, 6-12)</button>
                <button id="yearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="user-acquisitions-chart"
                    data-labels="{{ json_encode($labels) }}"
                    data-new-users-data="{{ json_encode($newUsersData) }}"
                    data-returning-users-data="{{ json_encode($returningUsersData) }}"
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
    var canvas = document.getElementById('user-acquisitions-chart');
    if (canvas) {
        // Retrieve full year data from data attributes
        const allLabels = JSON.parse(canvas.dataset.labels);
        const allNewUsersData = JSON.parse(canvas.dataset.newUsersData);
        const allReturningUsersData = JSON.parse(canvas.dataset.returningUsersData);

        // Define color variables
        const primaryColor = canvas.dataset.primaryColor;
        const secondaryColor = canvas.dataset.secondaryColor;
        const lightPrimaryColor = canvas.dataset.lightPrimaryColor; // Will be the specific blue
        const lightSecondaryColor = canvas.dataset.lightSecondaryColor; // Will be the lighter blue

        // Slice data for 6-month views
        const janToJunLabels = allLabels.slice(0, 6);
        const janToJunNewUsers = allNewUsersData.slice(0, 6);
        const janToJunReturningUsers = allReturningUsersData.slice(0, 6);

        const julToDecLabels = allLabels.slice(6, 12);
        const julToDecNewUsers = allNewUsersData.slice(6, 12);
        const julToDecReturningUsers = allReturningUsersData.slice(6, 12);

        // State variables
        let currentMonthView = 'jan-jun'; // Initial view
        let myChart; // To hold the chart instance

        // Function to update chart data
        function updateChart(labels, newUsers, returningUsers) {
            myChart.data.labels = labels;
            myChart.data.datasets[0].data = newUsers;
            myChart.data.datasets[1].data = returningUsers;
            myChart.update();
        }

        // Initialize the chart with Jan-Jun data
        var ctx = canvas.getContext('2d');
        myChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: janToJunLabels, // Start with Jan-Jun
                datasets: [
                    {
                        label: 'New Users',
                        data: janToJunNewUsers,
                        backgroundColor: lightPrimaryColor, // Uses the blue from component
                        // borderColor: primaryColor, // REMOVED BORDER COLOR
                        borderWidth: 0, // Set to 0 to ensure no border
                        borderRadius: 5,
                        categoryPercentage: 0.8,
                        barPercentage: 0.9
                    },
                    {
                        label: 'Returning Users',
                        data: janToJunReturningUsers,
                        backgroundColor: lightSecondaryColor, // Uses the lighter blue from component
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
                            // Legend box color will default to backgroundColor if borderColor is absent.
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (context.parsed.y !== null) {
                                    label += ': ' + context.parsed.y;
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

        // Event Listeners for buttons
        const monthToggleBtn = document.getElementById('monthToggleBtn');
        const yearViewBtn = document.getElementById('yearViewBtn');

        monthToggleBtn.addEventListener('click', function() {
            if (currentMonthView === 'jan-jun' || currentMonthView === 'full-year') {
                updateChart(julToDecLabels, julToDecNewUsers, julToDecReturningUsers);
                currentMonthView = 'jul-dec';
                // Update button text for next click based on the 6-month view
                monthToggleBtn.textContent = '6 Months (7-12)';
            } else { // currentMonthView is 'jul-dec'
                updateChart(janToJunLabels, janToJunNewUsers, janToJunReturningUsers);
                currentMonthView = 'jan-jun';
                // Update button text for next click based on the 6-month view
                monthToggleBtn.textContent = '6 Months (1-6)';
            }
            // Update active button styling
            monthToggleBtn.classList.add('active');
            monthToggleBtn.classList.remove('active'); // Ensure only one active class if toggling text
            yearViewBtn.classList.remove('active');
        });

        yearViewBtn.addEventListener('click', function() {
            updateChart(allLabels, allNewUsersData, allReturningUsersData);
            currentMonthView = 'full-year'; // Set state to full year
            // Reset month toggle button text when year view is selected
            monthToggleBtn.textContent = '6 Months (1-6, 6-12)';
            // Update active button styling
            yearViewBtn.classList.add('active');
            monthToggleBtn.classList.remove('active');
        });
    }
});
</script>