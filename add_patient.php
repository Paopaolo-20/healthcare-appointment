<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $appointment_date = $_POST['appointment_date'];
    $selected_service = $_POST['service'];
    $custom_service = trim($_POST['custom_service']);
    $amount = $_POST['amount'] ?? 0;

    $stmt = $pdo->prepare("SELECT id FROM patients WHERE username = ?");
    $stmt->execute([$username]);
    $patient = $stmt->fetch();

    if (!$patient) {
        $message = "danger";
        $messageText = "Username not found. Please register first.";
    } else {
        $patient_id = $patient['id'];

        if (!empty($custom_service)) {
            $stmt = $pdo->prepare("INSERT INTO services (service_name, amount, description) VALUES (?, ?, 'Custom service added by patient')");
            $stmt->execute([$custom_service, $amount]);
            $service_id = $pdo->lastInsertId();
        } else {
            $service_id = $selected_service;
        }

        $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, service_id, appointment_date, status) VALUES (?, ?, ?, 'Pending')");
        $stmt->execute([$patient_id, $service_id, $appointment_date]);

        $message = "success";
        $messageText = "Appointment booked successfully!";
    }
}

$services = $pdo->query("SELECT * FROM services ORDER BY service_name ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Book Appointment | HealthCare System</title>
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
.btn-primary {
  background: linear-gradient(135deg, #28A745 0%, #20c997 100%);
  border: none;
  padding: 0.75rem;
  font-weight: 600;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #20c997 0%, #28A745 100%);
  transform: translateY(-2px);
}
#customServiceDiv {
  background: #f8f9fa;
  padding: 1.5rem;
  border-radius: 0.5rem;
  border-left: 4px solid #2C5F8D;
}
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow-lg">
        <div class="card-header border-0">
          <i class="fas fa-calendar-check"></i>
          <h2 class="mb-0">Book Appointment</h2>
          <p class="mb-0">Schedule your healthcare service</p>
        </div>
        <div class="card-body p-4">

          
          <form method="POST">
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-stethoscope me-2"></i>Service</label>
              <select name="service" id="service" class="form-select" onchange="toggleCustomService()" required>
                <option value="">-- Select a Service --</option>
                <?php foreach ($services as $s): ?>
                  <option value="<?php echo $s['id']; ?>">
                    <?php echo htmlspecialchars($s['service_name']); ?> - ₱<?php echo number_format($s['amount'], 2); ?>
                  </option>
                <?php endforeach; ?>
                <option value="other">✨ Other (Custom Service)</option>
              </select>
            </div>
            <div id="customServiceDiv" style="display:none;" class="mb-3">
              <div class="mb-3">
                <label class="form-label"><i class="fas fa-pen me-2"></i>Custom Service Name</label>
                <input type="text" name="custom_service" class="form-control">
              </div>
             
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-calendar-alt me-2"></i>Appointment Date</label>
              <input type="date" name="appointment_date" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
              <i class="fas fa-check-circle me-2"></i>Book Appointment
            </button>
          </form>
        </div>
        <div class="card-footer text-center">
          <a href="patient_profile.php" class="text-decoration-none">
            <i class="fas fa-clipboard-list me-2"></i>Check Appointment Status
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function toggleCustomService() {
  const select = document.getElementById('service');
  const customDiv = document.getElementById('customServiceDiv');
  customDiv.style.display = select.value === 'other' ? 'block' : 'none';
}
</script>

<div class="modal fade" id="messageModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" id="modalHeader">
        <h5 class="modal-title" id="modalTitle"></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i id="modalIcon" style="font-size: 4rem;"></i>
        <h4 class="mt-3" id="modalMessage"></h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn" id="modalBtn" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>

<script>
<?php if (isset($message)): ?>
const modal = new bootstrap.Modal(document.getElementById('messageModal'));
const isSuccess = '<?php echo $message; ?>' === 'success';
if (isSuccess) {
  document.getElementById('modalHeader').className = 'modal-header bg-success text-white';
  document.getElementById('modalIcon').className = 'fas fa-check-circle text-success';
  document.getElementById('modalBtn').className = 'btn btn-success';
} else {
  document.getElementById('modalHeader').className = 'modal-header bg-danger text-white';
  document.getElementById('modalIcon').className = 'fas fa-exclamation-circle text-danger';
  document.getElementById('modalBtn').className = 'btn btn-danger';
}
document.getElementById('modalTitle').innerHTML = '<i class="fas fa-' + (isSuccess ? 'check' : 'exclamation') + '-circle me-2"></i>' + (isSuccess ? 'Success' : 'Error');
document.getElementById('modalMessage').textContent = '<?php echo $messageText; ?>';
modal.show();
<?php endif; ?>
</script>
</body>
</html>
