<div class="card h-100 shadow-sm border-0" style="font-family: 'Poppins', sans-serif;">
    <div class="card-body p-4 d-flex flex-column">
        <div class="d-flex align-items-center mb-3">
            <div class="rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px; background-color: rgba(1, 93, 196, 0.1);">
                {{-- Updated SVG Icon for Projects --}}
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6" style="color: #015dc4; width: 24px; height: 24px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.35 3.836c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.664m-5.8 0A2.251 2.251 0 0 1 13.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m8.9-4.414c.376.023.75.05 1.124.08 1.131.094 1.976 1.057 1.976 2.192V16.5A2.25 2.25 0 0 1 18 18.75h-2.25m-7.5-10.5H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V18.75m-7.5-10.5h6.375c.621 0 1.125.504 1.125 1.125v9.375m-8.25-3 1.5 1.5 3-3.75" />
                </svg>
            </div>
            <h5 class="card-title text-muted fw-bold mb-0" style="font-size: 1rem;">Projects Overview</h5>
            <div class="ms-auto">
                <button id="projectMonthToggleBtn" class="btn btn-sm btn-outline-secondary me-1 active" style="font-size: 0.75rem;">6 Months (1-6)</button>
                <button id="projectYearViewBtn" class="btn btn-sm btn-outline-secondary" style="font-size: 0.75rem;">Year</button>
            </div>
        </div>

        <div class="mt-2 flex-grow-1" style="height: 250px;">
            <canvas id="projects-chart"
                data-labels="{{ json_encode($labels) }}"
                data-ongoing-projects-data="{{ json_encode($ongoingProjectsData) }}"
                data-completed-projects-data="{{ json_encode($completedProjectsData) }}"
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
    var canvas = document.getElementById('projects-chart');
    if (canvas) {
        const allLabels = JSON.parse(canvas.dataset.labels);
        const allOngoingProjectsData = JSON.parse(canvas.dataset.ongoingProjectsData);
        const allCompletedProjectsData = JSON.parse(canvas.dataset.completedProjectsData);

        const lightPrimaryColor = canvas.dataset.lightPrimaryColor;
        const lightSecondaryColor = canvas.dataset.lightSecondaryColor;

        const janToJunLabels = allLabels.slice(0, 6);
        const janToJunOngoingProjects = allOngoingProjectsData.slice(0, 6);
        const janToJunCompletedProjects = allCompletedProjectsData.slice(0, 6);

        const julToDecLabels = allLabels.slice(6, 12);
        const julToDecOngoingProjects = allOngoingProjectsData.slice(6, 12);
        const julToDecCompletedProjects = allCompletedProjectsData.slice(6, 12);

        let currentProjectView = 'jan-jun';
        let myProjectChart;

        function updateProjectChart(labels, ongoingData, completedData) {
            myProjectChart.data.labels = labels;
            myProjectChart.data.datasets[0].data = ongoingData;
            myProjectChart.data.datasets[1].data = completedData;
            myProjectChart.update();
        }

        var ctx = canvas.getContext('2d');
        myProjectChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: janToJunLabels,
                datasets: [
                    {
                        label: 'Ongoing Projects',
                        data: janToJunOngoingProjects,
                        backgroundColor: lightPrimaryColor,
                        borderWidth: 0,
                        borderRadius: 5,
                        categoryPercentage: 0.8,
                        barPercentage: 0.9
                    },
                    {
                        label: 'Completed Projects',
                        data: janToJunCompletedProjects,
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
                                    label += context.parsed.y + ' Projects';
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

        const projectMonthToggleBtn = document.getElementById('projectMonthToggleBtn');
        const projectYearViewBtn = document.getElementById('projectYearViewBtn');

        projectMonthToggleBtn.addEventListener('click', function() {
            if (currentProjectView === 'jan-jun' || currentProjectView === 'full-year') {
                updateProjectChart(julToDecLabels, julToDecOngoingProjects, julToDecCompletedProjects);
                currentProjectView = 'jul-dec';
                this.textContent = '6 Months (7-12)';
            } else {
                updateProjectChart(janToJunLabels, janToJunOngoingProjects, janToJunCompletedProjects);
                currentProjectView = 'jan-jun';
                this.textContent = '6 Months (1-6)';
            }
            projectMonthToggleBtn.classList.add('active');
            projectYearViewBtn.classList.remove('active');
        });

        projectYearViewBtn.addEventListener('click', function() {
            updateProjectChart(allLabels, allOngoingProjectsData, allCompletedProjectsData);
            currentProjectView = 'full-year';
            projectMonthToggleBtn.textContent = '6 Months (1-6)';
            projectYearViewBtn.classList.add('active');
            projectMonthToggleBtn.classList.remove('active');
        });
    }
});
</script>