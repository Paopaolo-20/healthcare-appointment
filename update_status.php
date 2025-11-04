<?php
session_start();
header('Content-Type: application/json');
include 'db.php';

if (!isset($_SESSION['admin'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
    $status = isset($_POST['status']) ? $_POST['status'] : '';

    if ($id <= 0 || !in_array($status, ['Accepted', 'Declined'])) {
        echo json_encode(['success' => false, 'message' => 'Invalid data']);
        exit;
    }

    try {
       
        $stmt = $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?");
        $ok = $stmt->execute([$status, $id]);

        if ($ok) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database update failed']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
?>
