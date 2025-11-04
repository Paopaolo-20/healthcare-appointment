<?php
session_start();
include 'db.php';

if (!isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Analytics | HealthCare System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { background: #f8f9fa; }
.navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 2rem; }
.chart-container { height: 400px; padding: 20px; }
</style>
</head>
<body>
<nav class="navbar navbar-dark mb-4">
  <div class="container-fluid">
    <a href="dashboard.php" class="navbar-brand">
      <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
    </a>
    <span class="navbar-brand mb-0 h1">
      <i class="fas fa-chart-line me-2"></i>Analytics & Visualizations
    </span>
    <div class="d-flex align-items-center">
      <span class="text-white me-3"><i class="fas fa-user-shield me-2"></i><?php echo htmlspecialchars($_SESSION['admin']); ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <div class="row">
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Weekly Appointments Trend</h5>
        </div>
        <div class="card-body chart-container">
          <canvas id="lineChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0"><i class="fas fa-chart-bar me-2"></i>Patient Age Distribution</h5>
        </div>
        <div class="card-body chart-container">
          <canvas id="barChart"></canvas>
        </div>
      </div>
    </div>
    <div class="col-12 mb-4">
      <div class="card">
        <div class="card-header bg-info text-white">
          <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Services Distribution</h5>
        </div>
        <div class="card-body chart-container">
          <canvas id="pieChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
fetch('fetch_data.php')
  .then(res => res.json())
  .then(data => {
    new Chart(document.getElementById('lineChart'), {
      type: 'line',
      data: {
        labels: ['Week 1', 'Week 2', 'Week 3'],
        datasets: [{
          label: 'Appointments',
          data: data.line,
          borderColor: '#667eea',
          backgroundColor: 'rgba(102, 126, 234, 0.1)',
          tension: 0.4,
          fill: true
        }]
      },
      options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { legend: { display: true } }
      }
    });

    new Chart(document.getElementById('barChart'), {
      type: 'bar',
      data: {
        labels: ['Children (0-12)', 'Teens (13-19)', 'Adults (20-59)', 'Seniors (60+)'],
        datasets: [{
          label: 'Number of Patients',
          data: data.bar,
          backgroundColor: ['#667eea', '#764ba2', '#2C5F8D', '#1e88e5']
        }]
      },
      options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: { legend: { display: false } }
      }
    });

    const total = data.pie.data.reduce((a, b) => a + b, 0);
    const labelsWithPercentage = data.pie.labels.map((label, index) => {
      const percentage = ((data.pie.data[index] / total) * 100).toFixed(1);
      return label + ' (' + percentage + '%)';
    });

    new Chart(document.getElementById('pieChart'), {
      type: 'pie',
      data: {
        labels: labelsWithPercentage,
        datasets: [{
          data: data.pie.data,
          backgroundColor: ['#667eea', '#764ba2', '#2C5F8D', '#1e88e5', '#28a745', '#ffc107', '#dc3545', '#17a2b8']
        }]
      },
      options: { 
        responsive: true, 
        maintainAspectRatio: false,
        plugins: {
          legend: {
            position: 'right',
            labels: {
              font: { size: 14 },
              padding: 15
            }
          },
          tooltip: {
            callbacks: {
              label: function(context) {
                return context.label + ': ' + context.parsed + ' appointments';
              }
            }
          }
        }
      }
    });
  });
</script>
</body>
</html>
