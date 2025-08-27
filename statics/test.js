document.addEventListener('DOMContentLoaded', function () {
    fetch('statics/test.php')
        .then(response => response.json())
        .then(data => {
            console.log(data);  // تأكد من جلب البيانات بشكل صحيح

            // Requests per Medical Center
            const medicalCenterChart = new Chart(document.getElementById('medicalCenterChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: data.medicalCenters.map(mc => mc.medical_center_location),
                    datasets: [{
                        label: 'Requests per Medical Center',
                        data: data.medicalCenters.map(mc => mc.requests),
                        backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0'],
                        hoverBackgroundColor: ['#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40', '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Requests per Month
            const monthlyChart = new Chart(document.getElementById('monthlyChart').getContext('2d'), {
                type: 'bar',
                data: {
                    labels: data.monthlyRequests.map(mr => mr.month),
                    datasets: [{
                        label: 'Requests per Month',
                        data: data.monthlyRequests.map(mr => mr.requests),
                        backgroundColor: '#F34646'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Requests by Status
            const statusChart = new Chart(document.getElementById('statusChart').getContext('2d'), {
                type: 'pie',
                data: {
                    labels: data.statusRequests.map(sr => sr.Request_status),
                    datasets: [{
                        label: 'Requests by Status',
                        data: data.statusRequests.map(sr => sr.requests),
                        backgroundColor: ['#000000', '#F34646', '#BFBFBF'],
                        hoverBackgroundColor: ['#000000', '#F34646', '#BFBFBF']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        })
        .catch(error => console.error('Error fetching data:', error));
});
