<?php
session_start();
include 'db.php';

if (isset($_SESSION['admin'])) {
    header('Location: admin_login.php');
    exit;
}

$stmt = $pdo->query("
    SELECT a.id, p.full_name, p.age, s.service_name, a.appointment_date, a.created_at, a.status
    FROM appointments a
    JOIN patients p ON a.patient_id = p.id
    LEFT JOIN services s ON a.service_id = s.id
    ORDER BY a.appointment_date DESC
");
$appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | HealthCare System</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body { background: #f8f9fa; }
.navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.card { border: none; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
.badge-pending { background: #ffc107; }
.badge-accepted { background: #28a745; }
.badge-declined { background: #dc3545; }
</style>
</head>
<body>
<nav class="navbar navbar-dark mb-4">
  <div class="container-fluid">
    <span class="navbar-brand mb-0 h1">
      <i class="fas fa-hospital me-2"></i>HealthCare Admin Dashboard
    </span>
    <div class="d-flex align-items-center">
      <a href="analytics.php" class="btn btn-outline-light btn-sm me-2">
        <i class="fas fa-chart-line me-2"></i>Analytics
      </a>
      <span class="text-white me-3"><i class="fas fa-user-shield me-2"></i><?php echo htmlspecialchars($_SESSION['admin']); ?></span>
      <a href="logout.php" class="btn btn-outline-light btn-sm">
        <i class="fas fa-sign-out-alt me-2"></i>Logout
      </a>
    </div>
  </div>
</nav>

<div class="container-fluid">
  <h4 class="mb-3"><i class="fas fa-users me-2"></i>Patient Appointments</h4>
  <div class="card">
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-hover">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Full Name</th>
              <th>Age</th>
              <th>Service</th>
              <th>Date</th>
              <th>Created</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (count($appointments) > 0): ?>
              <?php foreach ($appointments as $a): ?>
                <tr>
                  <td><?php echo $a['id']; ?></td>
                  <td><?php echo htmlspecialchars($a['full_name']); ?></td>
                  <td><?php echo htmlspecialchars($a['age']); ?></td>
                  <td><?php echo htmlspecialchars($a['service_name'] ?? 'Other'); ?></td>
                  <td><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                  <td><?php echo date('M d, Y', strtotime($a['created_at'])); ?></td>
                  <td class="status-<?php echo $a['id']; ?>">
                    <span class="badge badge-<?php echo strtolower($a['status']); ?>">
                      <?php echo $a['status']; ?>
                    </span>
                  </td>
                  <td>
                    <?php if (strtolower($a['status']) === 'pending'): ?>
                      <button class="btn btn-success btn-sm" onclick="updateStatus(<?php echo $a['id']; ?>, 'Accepted')">
                        <i class="fas fa-check"></i> Accept
                      </button>
                      <button class="btn btn-danger btn-sm" onclick="updateStatus(<?php echo $a['id']; ?>, 'Declined')">
                        <i class="fas fa-times"></i> Decline
                      </button>
                    <?php else: ?>
                      <em class="text-muted"><?php echo $a['status']; ?></em>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="8" class="text-center">No appointments yet.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="successModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Success</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
        <h4 class="mt-3" id="successMessage">Status updated successfully!</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="errorModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fas fa-exclamation-circle me-2"></i>Error</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-exclamation-circle text-danger" style="font-size: 4rem;"></i>
        <h4 class="mt-3" id="errorMessage">Failed to update status</h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>


<div class="modal fade" id="confirmModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-warning">
        <h5 class="modal-title"><i class="fas fa-question-circle me-2"></i>Confirm Action</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body text-center py-4">
        <i class="fas fa-question-circle text-warning" style="font-size: 4rem;"></i>
        <h4 class="mt-3" id="confirmMessage"></h4>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="button" class="btn btn-primary" id="confirmBtn">Confirm</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let currentId, currentStatus;
const confirmModal = new bootstrap.Modal(document.getElementById('confirmModal'));
const successModal = new bootstrap.Modal(document.getElementById('successModal'));
const errorModal = new bootstrap.Modal(document.getElementById('errorModal'));

function updateStatus(id, status) {
  currentId = id;
  currentStatus = status;
  document.getElementById('confirmMessage').textContent = `Are you sure you want to ${status.toLowerCase()} this appointment?`;
  confirmModal.show();
}

document.getElementById('confirmBtn').addEventListener('click', function() {
  confirmModal.hide();
  
  const formData = new FormData();
  formData.append('id', currentId);
  formData.append('status', currentStatus);

  fetch('update_status.php', { method: 'POST', body: formData })
  .then(res => res.json())
  .then(data => {
    if (data.success) {
      const statusCell = document.querySelector(`.status-${currentId}`);
      statusCell.innerHTML = `<span class="badge badge-${currentStatus.toLowerCase()}">${currentStatus}</span>`;
      const row = statusCell.parentElement;
      const actionCell = row.querySelector('td:last-child');
      actionCell.innerHTML = `<em class="text-muted">${currentStatus}</em>`;
      
      document.getElementById('successMessage').textContent = `Appointment ${currentStatus.toLowerCase()} successfully!`;
      successModal.show();
    } else {
      document.getElementById('errorMessage').textContent = data.message || 'Failed to update status';
      errorModal.show();
    }
  })
  .catch(err => {
    document.getElementById('errorMessage').textContent = 'Network error occurred';
    errorModal.show();
  });
});
</script>
</body>
</html>
