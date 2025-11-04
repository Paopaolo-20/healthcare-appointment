<?php
session_start();
include 'db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM role WHERE username = ?");
        $stmt->execute([$username]);
        $admin = $stmt->fetch();

        if ($admin) {
            $inputHash = hash('sha1', $password);
            if ($inputHash === $admin['password_hash']) {
                $_SESSION['admin'] = $admin['username'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = "Wrong password!";
            }
        } else {
            $error = "Username not found!";
        }
    } catch (Exception $e) {
        $error = "Error: " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | HealthCare System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  display: flex;
  align-items: center;
}
.card-header {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  text-align: center;
  padding: 2.5rem;
}
.card-header i { font-size: 4rem; margin-bottom: 1rem; }
.btn-primary {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  border: none;
  padding: 0.75rem;
  font-weight: 600;
}
.btn-primary:hover {
  background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
  transform: translateY(-2px);
}
</style>
</head>
<body>
<div class="container">
  <div class="row justify-content-center">
    <div class="col-md-5">
      <div class="card shadow-lg">
        <div class="card-header border-0">
          <i class="fas fa-user-shield"></i>
          <h2 class="mb-0">Admin Login</h2>
          <p class="mb-0">Healthcare Management System</p>
        </div>
        <div class="card-body p-4">
          <form method="POST" action="">
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-user me-2"></i>Username</label>
              <input type="text" name="username" class="form-control form-control-lg" required autofocus>
            </div>
            <div class="mb-3">
              <label class="form-label"><i class="fas fa-lock me-2"></i>Password</label>
              <input type="password" name="password" class="form-control form-control-lg" required>
            </div>
            <button type="submit" class="btn btn-primary btn-lg w-100">
              <i class="fas fa-sign-in-alt me-2"></i>Login
            </button>
          </form>
        </div>
        <div class="card-footer text-center text-muted">
          <small><i class="fas fa-info-circle"></i> Username: admin | Password: password</small>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="errorModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Login Failed</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
        <h4 class="mt-3"><?php echo htmlspecialchars($error); ?></h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Try Again</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if (!empty($error)): ?>
const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));
errorModal.show();
<?php endif; ?>
</script>
</body>
</html>
