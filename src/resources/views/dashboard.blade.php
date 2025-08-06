<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard Responsive</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <style>
    body {
      overflow-x: hidden;
    }
    .sidebar {
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      width: 220px;
      background-color: #343a40;
      padding-top: 20px;
    }
    .sidebar a {
      color: #fff;
      text-decoration: none;
      display: block;
      padding: 10px 20px;
    }
    .sidebar a:hover {
      background-color: #495057;
    }
    .main-content {
      margin-left: 220px;
      padding: 20px;
    }
    @media (max-width: 768px) {
      .sidebar {
        position: relative;
        width: 100%;
        height: auto;
      }
      .main-content {
        margin-left: 0;
      }
    }

    canvas {
      max-height: 250px !important;
    }

    /* Paginación básica para tabla */
    .table-pagination {
      display: flex;
      justify-content: end;
      margin-top: 10px;
    }

    .table-pagination .page-link {
      cursor: pointer;
    }

    .hidden-row {
      display: none;
    }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h4 class="text-white text-center">Dashboard</h4>
    <a href="#">Inicio</a>
    <a href="#">Reportes</a>
    <a href="#">Estadísticas</a>
    <a href="#">Configuración</a>
  </div>

  <!-- Main Content -->
  <div class="main-content">
    <div class="container-fluid">
      <div class="row">
        <!-- Donut Chart -->
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header">Distribución de Ventas</div>
            <div class="card-body">
              <canvas id="donutChart"></canvas>
            </div>
          </div>
        </div>

        <!-- Line Chart -->
        <div class="col-md-6 mb-4">
          <div class="card">
            <div class="card-header">Usuarios Activos</div>
            <div class="card-body">
              <canvas id="lineChart"></canvas>
            </div>
          </div>
        </div>
      </div>

      <!-- Tabla -->
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">Últimas Transacciones</div>
            <div class="card-body table-responsive">
              <table id="tablaTransacciones" class="table table-striped">
                <thead>
                  <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Producto</th>
                    <th>Monto</th>
                    <th>Fecha</th>
                  </tr>
                </thead>
                <tbody>
                  <!-- 10 filas de ejemplo -->
                  <tr><td>1</td><td>Ana Pérez</td><td>Licencia Pro</td><td>$120</td><td>2025-08-01</td></tr>
                  <tr><td>2</td><td>Carlos Ruiz</td><td>Curso Online</td><td>$89</td><td>2025-08-02</td></tr>
                  <tr><td>3</td><td>Lucía Torres</td><td>Suscripción</td><td>$49</td><td>2025-08-03</td></tr>
                  <tr><td>4</td><td>Pedro Gómez</td><td>Consultoría</td><td>$200</td><td>2025-08-04</td></tr>
                  <tr><td>5</td><td>Elena Mendoza</td><td>Web Hosting</td><td>$75</td><td>2025-08-05</td></tr>
                  <tr><td>6</td><td>Laura Vega</td><td>Licencia Básica</td><td>$60</td><td>2025-08-06</td></tr>
                  <tr><td>7</td><td>Roberto Díaz</td><td>Soporte Premium</td><td>$150</td><td>2025-08-07</td></tr>
                  <tr><td>8</td><td>María López</td><td>Actualización</td><td>$30</td><td>2025-08-08</td></tr>
                  <tr><td>9</td><td>José Ramírez</td><td>Curso Intensivo</td><td>$95</td><td>2025-08-09</td></tr>
                  <tr><td>10</td><td>Eva Morales</td><td>Consultoría</td><td>$180</td><td>2025-08-10</td></tr>
                </tbody>
              </table>

              <!-- Paginación Bootstrap -->
              <nav class="table-pagination">
                <ul class="pagination pagination-sm">
                  <li class="page-item"><a class="page-link" onclick="mostrarPagina(1)">1</a></li>
                  <li class="page-item"><a class="page-link" onclick="mostrarPagina(2)">2</a></li>
                </ul>
              </nav>

            </div>
          </div>
        </div>
      </div>

    </div>
  </div>

  <!-- Charts -->
  <script>
    // Donut
    const donutCtx = document.getElementById('donutChart').getContext('2d');
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Producto A', 'Producto B', 'Producto C'],
        datasets: [{
          label: 'Ventas',
          data: [300, 150, 100],
          backgroundColor: [
            'rgba(75, 192, 192, 0.7)',
            'rgba(255, 159, 64, 0.7)',
            'rgba(153, 102, 255, 0.7)'
          ],
          borderColor: [
            'rgba(75, 192, 192, 1)',
            'rgba(255, 159, 64, 1)',
            'rgba(153, 102, 255, 1)'
          ],
          borderWidth: 1
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });

    // Line
    const lineCtx = document.getElementById('lineChart').getContext('2d');
    new Chart(lineCtx, {
      type: 'line',
      data: {
        labels: ['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'],
        datasets: [{
          label: 'Usuarios Activos',
          data: [120, 135, 150, 145, 160, 170, 165],
          fill: false,
          borderColor: 'rgba(255, 99, 132, 1)',
          tension: 0.3
        }]
      },
      options: {
        responsive: true,
        scales: {
          y: { beginAtZero: true }
        }
      }
    });
  </script>

  <!-- Tabla con paginación simple (2 páginas de 5 elementos) -->
  <script>
    const filas = document.querySelectorAll("#tablaTransacciones tbody tr");
    const porPagina = 5;

    function mostrarPagina(pagina) {
      const inicio = (pagina - 1) * porPagina;
      const fin = inicio + porPagina;

      filas.forEach((fila, i) => {
        fila.style.display = i >= inicio && i < fin ? "" : "none";
      });
    }

    // Mostrar primera página por defecto
    mostrarPagina(1);
  </script>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
