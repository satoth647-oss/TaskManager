const colors = ['#4e79a7', '#f28e2b', '#59a14f', '#e15759', '#b07aa1'];
const barOptions = { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } };

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: dashboardData.statusLabels,
        datasets: [{ data: dashboardData.statusData, backgroundColor: colors }]
    }
});

new Chart(document.getElementById('priorityChart'), {
    type: 'bar',
    data: {
        labels: dashboardData.priorityLabels,
        datasets: [{ label: 'Tasks', data: dashboardData.priorityData, backgroundColor: colors[0] }]
    },
    options: barOptions
});

new Chart(document.getElementById('categoryChart'), {
    type: 'bar',
    data: {
        labels: dashboardData.categoryLabels,
        datasets: [{ label: 'Tasks', data: dashboardData.categoryData, backgroundColor: colors[1] }]
    },
    options: barOptions
});

new Chart(document.getElementById('monthChart'), {
    type: 'bar',
    data: {
        labels: dashboardData.monthLabels,
        datasets: [
            { label: 'All tasks', data: dashboardData.monthTotal, backgroundColor: colors[0] },
            { label: 'Completed', data: dashboardData.monthDone, backgroundColor: colors[2] }
        ]
    },
    options: barOptions
});
