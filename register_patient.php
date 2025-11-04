<?php
include 'db.php';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $age = $_POST['age'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];

    $check = $pdo->prepare("SELECT * FROM patients WHERE username = ?");
    $check->execute([$username]);

    if ($check->rowCount() > 0) {
        $message = "danger";
        $messageText = "Username already exists.";
    } else {
        $stmt = $pdo->prepare("INSERT INTO patients (username, full_name, age, phone, email, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$username, $full_name, $age, $phone, $email, $address]);
        header("Location: add_patient.php?username=" . urlencode($username));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Patient Registration | HealthCare System</title>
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
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="card shadow-lg">
        <div class="card-header border-0">
          <i class="fas fa-user-plus"></i>
          <h2 class="mb-0">Patient Registration</h2>
          <p class="mb-0">Create your healthcare account</p>
        </div>
        <div class="card-body p-4">

          
          <form method="POST">
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
                <input type="text" name="username" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-id-card me-2"></i>Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-birthday-cake me-2"></i>Age</label>
                <input type="number" name="age" min="1" class="form-control" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-phone me-2"></i>Phone</label>
                <input type="text" name="phone" class="form-control" required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-envelope me-2"></i>Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-map-marker-alt me-2"></i>Address</label>
              <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
              <i class="fas fa-check-circle me-2"></i>Register Now
            </button>
          </form>
        </div>
        <div class="card-footer text-center">
          <a href="add_patient.php" class="text-decoration-none">
            <i class="fas fa-calendar-check me-2"></i>Already registered? Book Appointment
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="errorModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Error</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
        <h4 class="mt-3"><?php echo isset($messageText) ? $messageText : ''; ?></h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

<script>
<?php if ($message): ?>
const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
errorModal.show();
<?php endif; ?>
</script>
</body>
</html>
