
    fetch('https://api.example.com/data')
        .then(response => response.json())
        .then(data => {
            console.log('Fetched data:', data);
        })
        .catch(error => {
            console.error('Error fetching data:', error);
        });
        const ctx = document.getElementById('professionChart').getContext('2d');
        const professionChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Casablanca', 'Rabat', 'Fès'],
                datasets: [{
                    label: 'Avocats',
                    data: [10, 8, 7],
                    backgroundColor: '#1F6FEB'
                }, {
                    label: 'Huissiers',
                    data: [5, 3, 2],
                    backgroundColor: '#FF7A00'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                }
            }
        });
