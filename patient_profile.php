<?php
include 'db.php';
$statusMessage = '';
$appointments = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);

    $stmt = $pdo->prepare("
        SELECT a.*, p.full_name, s.service_name, s.amount
        FROM appointments a 
        JOIN patients p ON a.patient_id = p.id 
        LEFT JOIN services s ON a.service_id = s.id
        WHERE p.username = ?
        ORDER BY a.created_at DESC
    ");
    $stmt->execute([$username]);
    $appointments = $stmt->fetchAll();

    if (!$appointments) {
        $statusMessage = "No appointments found for this username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Appointment Status | HealthCare System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background: linear-gradient(135deg, #2C5F8D 0%, #1e88e5 100%);
  min-height: 100vh;
  padding: 3rem 0;
}
.card-header {
  background: linear-gradient(135deg, #2C5F8D 0%, #1e88e5 100%);
  color: white;
  text-align: center;
  padding: 2rem;
}
.card-header i { font-size: 3.5rem; margin-bottom: 1rem; }
.appointment-card {
  border-left: 4px solid #2C5F8D;
  transition: all 0.3s;
}
.appointment-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}
.badge-pending { background: #ffc107; }
.badge-accepted { background: #28a745; }
.badge-declined { background: #dc3545; }
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-lg mb-4">
        <div class="card-header border-0">
          <i class="fas fa-clipboard-list"></i>
          <h2 class="mb-0">Appointment Status</h2>
          <p class="mb-0">Check your appointment details</p>
        </div>
        <div class="card-body p-4">
          <form method="POST">
            <div class="input-group input-group-lg mb-3">
              <span class="input-group-text"><i class="fas fa-user"></i></span>
              <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
              <button type="submit" class="btn btn-primary">
                <i class="fas fa-search me-2"></i>Check Status
              </button>
            </div>
          </form>
          

        </div>
      </div>

      <?php foreach ($appointments as $app): ?>
        <div class="card appointment-card shadow mb-3">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0"><i class="fas fa-file-medical me-2"></i>Appointment #<?php echo $app['id']; ?></h5>
              <span class="badge badge-<?php echo strtolower($app['status']); ?> px-3 py-2">
                <?php 
                  $icons = ['pending' => 'clock', 'accepted' => 'check-circle', 'declined' => 'times-circle'];
                  echo '<i class="fas fa-'.$icons[strtolower($app['status'])].' me-2"></i>'.ucfirst($app['status']);
                ?>
              </span>
            </div>
            <div class="row">
              <div class="col-md-6 mb-2">
                <strong><i class="fas fa-user me-2 text-primary"></i>Name:</strong> <?php echo htmlspecialchars($app['full_name']); ?>
              </div>
              <div class="col-md-6 mb-2">
                <strong><i class="fas fa-stethoscope me-2 text-primary"></i>Service:</strong> <?php echo htmlspecialchars($app['service_name'] ?? 'N/A'); ?>
              </div>
              <div class="col-md-6 mb-2">
                <strong><i class="fas fa-calendar-alt me-2 text-primary"></i>Date:</strong> <?php echo htmlspecialchars($app['appointment_date']); ?>
              </div>
              <div class="col-md-6 mb-2">
                <strong><i class="fas fa-peso-sign me-2 text-primary"></i>Amount:</strong> ₱<?php echo number_format($app['amount'] ?? 0, 2); ?>
              </div>
              <?php if ($app['result']): ?>
                <div class="col-12 mt-2">
                  <div class="alert alert-info mb-0">
                    <strong><i class="fas fa-notes-medical me-2"></i>Remarks:</strong> <?php echo htmlspecialchars($app['result']); ?>
                  </div>
                </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if (!empty($appointments)): ?>
        <div class="text-center mt-4">
          <a href="add_patient.php" class="btn btn-success btn-lg">
            <i class="fas fa-plus-circle me-2"></i>Book Another Appointment
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- Info Modal -->
<div class="modal fade" id="infoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="fas fa-info-circle me-2"></i>Information</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-info-circle text-warning" style="font-size: 4rem;"></i>
        <h4 class="mt-3"><?php echo $statusMessage; ?></h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-warning" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
<?php if ($statusMessage): ?>
const infoModal = new bootstrap.Modal(document.getElementById('infoModal'));
infoModal.show();
<?php endif; ?>
</script>
</body>
</html>
