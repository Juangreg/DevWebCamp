(function () {
  const ctx = document.getElementById('myChart').getContext('2d');

  async function obtenerDatos() {
    try {
      const url = '/api/regalos'; // Asegúrate de que esta ruta sea correcta
      const respuesta = await fetch(url);
      const resultado = await respuesta.json();

      // Filtrar los que tengan total > 0 y convertir totales a números
      const datosFiltrados = resultado.filter(regalo => parseInt(regalo.total) > 0);

      const labels = datosFiltrados.map(regalo => regalo.nombre);
      const datos = datosFiltrados.map(regalo => parseInt(regalo.total));

      new Chart(ctx, {
        type: 'bar',
        data: {
          labels: labels,
          datasets: [{
            data: datos,
            backgroundColor: [
              'rgba(255, 99, 132, 0.6)',
              'rgba(54, 162, 235, 0.6)',
              'rgba(255, 206, 86, 0.6)',
              'rgba(75, 192, 192, 0.6)',
              'rgba(153, 102, 255, 0.6)',
              'rgba(255, 159, 64, 0.6)',
              'rgba(199, 199, 199, 0.6)',
              'rgba(100, 200, 100, 0.6)',
              'rgba(120, 100, 255, 0.6)',
              'rgba(255, 150, 200, 0.6)'
            ],
            borderColor: 'rgba(0, 0, 0, 0.1)',
            borderWidth: 1,
            borderRadius: 5,
            barThickness: 40
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: false //  Oculta el heading/leyenda
            },
            tooltip: {
              backgroundColor: '#333',
              titleColor: '#fff',
              bodyColor: '#fff'
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: {
                color: '#666',
                font: {
                  size: 12
                }
              },
              grid: {
                color: '#eee'
              }
            },
            x: {
              ticks: {
                color: '#666',
                font: {
                  size: 12
                }
              },
              grid: {
                display: false
              }
            }
          }
        }
      });

    } catch (error) {
      console.error('Error al obtener los datos para la gráfica:', error);
    }
  }

  obtenerDatos(); // ¡No olvides llamar la función!
})();
