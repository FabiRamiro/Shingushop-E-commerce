document.addEventListener('DOMContentLoaded', function() {
// Obtener los elementos canvas donde se mostrarán los gráficos
var ctxUsuarios = document.getElementById('chartUsuarios').getContext('2d');
var ctxProductos = document.getElementById('chartProductos').getContext('2d');
var ctxGanancias = document.getElementById('chartGanancias').getContext('2d');

// Obtener los datos necesarios para los gráficos desde el archivo PHP
fetch('chart_data.php')
  .then(response => response.json())
  .then(data => {
    // Gráfico de usuarios
    var chartUsuarios = new Chart(ctxUsuarios, {
        type: 'bar',
        data: {
            labels: ['Usuarios'],
            datasets: [{
                label: 'Cantidad de Usuarios',
                data: [data.totalUsers],
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Gráfico de productos y categorías
    var categories = [];
    var totals = [];

    data.productsData.forEach(row => {
      categories.push(row.category);
      totals.push(row.total);
    });

    var chartProductos = new Chart(ctxProductos, {
        type: 'pie',
        data: {
            labels: categories,
            datasets: [{
                label: 'Cantidad de Productos',
                data: totals,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    // Agrega más colores de fondo si tienes más categorías
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    // Agrega más colores de borde si tienes más categorías
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

    // Gráfico de ganancias
    var chartGanancias = new Chart(ctxGanancias, {
        type: 'doughnut',
        data: {
            labels: ['Ganancias'],
            datasets: [{
                label: 'Ganancias',
                data: [data.totalGanancias],
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                ],
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
  })
  .catch(error => console.error(error));
});  
