<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HealthCare Appointment System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
}
.hero-card {
  background: white;
  border-radius: 20px;
  box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.hero-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-align: center;
  padding: 3rem;
  border-radius: 20px 20px 0 0;
}
.hero-header i { font-size: 5rem; margin-bottom: 1rem; }
.nav-card {
  border: 2px solid #e9ecef;
  transition: all 0.3s;
  cursor: pointer;
  text-decoration: none;
  color: inherit;
}
.nav-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.2);
  border-color: #667eea;
}
.nav-card i { font-size: 3rem; color: #667eea; }
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-10">
      <div class="hero-card">
        <div class="hero-header">
          <i class="fas fa-hospital"></i>
          <h1 class="display-4 mb-0">HealthCare Appointment System</h1>
          
        </div>
        <div class="p-5">
          <h3 class="text-center mb-4">Choose an Option</h3>
          <div class="row g-4">
            <div class="col-md-6">
              <a href="admin_login.php" class="nav-card card h-100 text-decoration-none">
                <div class="card-body text-center p-4">
                  <i class="fas fa-user-shield mb-3"></i>
                  <h5 class="card-title">Admin Login</h5>
                  <p class="card-text text-muted">Access admin dashboard</p>
                </div>
              </a>
            </div>
            <div class="col-md-6">
              <a href="register_patient.php" class="nav-card card h-100 text-decoration-none">
                <div class="card-body text-center p-4">
                  <i class="fas fa-user-plus mb-3"></i>
                  <h5 class="card-title">Register Patient</h5>
                  <p class="card-text text-muted">Create new account</p>
                </div>
              </a>
            </div>
            <div class="col-md-6">
              <a href="add_patient.php" class="nav-card card h-100 text-decoration-none">
                <div class="card-body text-center p-4">
                  <i class="fas fa-calendar-check mb-3"></i>
                  <h5 class="card-title">Book Appointment</h5>
                  <p class="card-text text-muted">Schedule your visit</p>
                </div>
              </a>
            </div>
            <div class="col-md-6">
              <a href="patient_profile.php" class="nav-card card h-100 text-decoration-none">
                <div class="card-body text-center p-4">
                  <i class="fas fa-clipboard-list mb-3"></i>
                  <h5 class="card-title">Check Status</h5>
                  <p class="card-text text-muted">View appointments</p>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
