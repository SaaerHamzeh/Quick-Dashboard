document.addEventListener('DOMContentLoaded', function () {
    fetch('statics/test.php')
        .then(response => response.json())
        .then(data => {
            console.log(data);  // تأكد من جلب البيانات بشكل صحيح

            // Requests per Medical Center
            const medicalChart = new Chart(document.getElementById('medicalChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: data.medicalCenters.map(mc => mc.medical_center_location),
                    datasets: [{
                        label: 'Requests per Medical Center',
                        data: data.medicalCenters.map(mc => mc.requests),
                        backgroundColor: ['#F34646', '#000000', '#BFBFBF', '#2D3B3E', '#9966FF', '#FF9F40', '#F34646', '#000000', '#BFBFBF', '#2D3B3E'],
                        hoverBackgroundColor: ['#F34646', '#000000', '#BFBFBF', '#2D3B3E', '#9966FF', '#FF9F40', '#F34646', '#000000', '#BFBFBF', '#2D3B3E']
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });

            // Requests per Month
            const monthChart = new Chart(document.getElementById('monthChart').getContext('2d'), {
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
            const status = new Chart(document.getElementById('status').getContext('2d'), {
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
