const ctxVisits = document.getElementById('visitsChart').getContext('2d');
const visitsChart = new Chart(ctxVisits, {
    type: 'line',
    data: {
        labels: ['يناير', 'فبراير', 'مارس', 'أبريل', 'مايو', 'يونيو', 'يوليو'],
        datasets: [{
            label: 'عدد الزيارات',
            data: [300, 500, 400, 700, 900, 800, 1200],
            borderColor: 'rgba(75, 192, 192, 1)',
            backgroundColor: 'rgba(75, 192, 192, 0.2)',
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top',
            }
        },
        scales: {
            x: {
                title: {
                    display: true,
                    text: 'الشهر'
                }
            },
            y: {
                title: {
                    display: true,
                    text: 'عدد الزيارات'
                }
            }
        }
    }
});

// رسم مخطط المستخدمين (Pie Chart)
const ctxUsers = document.getElementById('usersChart').getContext('2d');
const usersChart = new Chart(ctxUsers, {
    type: 'pie',
    data: {
        labels: ['مستخدمين جدد', 'مستخدمين نشطين', 'مستخدمين عائدين'],
        datasets: [{
            data: [55, 25, 20],
            backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56'],
            hoverBackgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom',
            }
        }
    }
});