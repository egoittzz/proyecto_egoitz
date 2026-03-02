document.addEventListener('DOMContentLoaded', () => {
    console.log('Grafico.js loaded and DOM ready');
    const canvas = document.getElementById('grafico_altura');
    if (!canvas) {
        console.error('Canvas element #grafico_altura not found');
        return;
    }

    // obtain 2d drawing context for Chart.js
    const ctx = canvas.getContext ? canvas.getContext('2d') : canvas;
    if (!ctx) {
        console.error('Could not obtain 2D context from canvas');
        return;
    }

    const altura = [78, 99, 100, 57];

    try {
        const chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Enero', 'Febrero', 'Marzo', 'Abril'], // obligatorio
            datasets: [{
                label: 'Altura',
                data: altura,
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 2,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: {
                        color: 'white'
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: 'white'
                    }
                },
                x: {
                    ticks: {
                        color: 'white'
                    }
                }
            }
        }
    });
        console.log('Chart instance created', chart);
    } catch (err) {
        console.error('Chart initialization failed', err);
    }
});