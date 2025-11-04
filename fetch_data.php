<?php
header('Content-Type: application/json');
include 'db.php';


$lineData = [5, 7, 4];


$stmt = $pdo->query("
    SELECT 
        SUM(CASE WHEN age BETWEEN 0 AND 12 THEN 1 ELSE 0 END) AS children,
        SUM(CASE WHEN age BETWEEN 13 AND 19 THEN 1 ELSE 0 END) AS teens,
        SUM(CASE WHEN age BETWEEN 20 AND 59 THEN 1 ELSE 0 END) AS adults,
        SUM(CASE WHEN age >= 60 THEN 1 ELSE 0 END) AS seniors
    FROM patients
");
$barData = $stmt->fetch(PDO::FETCH_ASSOC);
$bar = [
    (int)$barData['children'], 
    (int)$barData['teens'], 
    (int)$barData['adults'], 
    (int)$barData['seniors']
];


$stmt2 = $pdo->query("
    SELECT s.service_name, COUNT(a.id) AS total
    FROM appointments a
    LEFT JOIN services s ON a.service_id = s.id
    GROUP BY s.service_name
");

$serviceLabels = [];
$serviceCounts = [];

while ($row = $stmt2->fetch(PDO::FETCH_ASSOC)) {
    $serviceLabels[] = $row['service_name'] ?? 'Unknown';
    $serviceCounts[] = (int)$row['total'];
}


echo json_encode([
    'line' => $lineData,
    'bar' => $bar,
    'pie' => [
        'labels' => $serviceLabels,
        'data' => $serviceCounts
    ]
]);
?>
