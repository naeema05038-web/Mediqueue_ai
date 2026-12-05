// public/js/dashboard.js
document.addEventListener("DOMContentLoaded", function() {
    const chartCanvas = document.getElementById('urgencyChart');
    
    if (chartCanvas) {
        const labels = window.chartLabels || [];
        const dataValues = window.chartData || [];

        new Chart(chartCanvas.getContext('2d'), {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Patients',
                    data: dataValues,
                    backgroundColor: ['#198754', '#ffc107', '#fd7e14', '#dc3545', '#8b0000'],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                }
            }
        });
    }
});