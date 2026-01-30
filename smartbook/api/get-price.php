<?php
// api/get-price.php
require_once '../config/database.php';

header('Content-Type: application/json');

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

if (empty($from) || empty($to)) {
    echo json_encode(['error' => 'يرجى تحديد المدن']);
    exit;
}

// البحث عن الرحلات بين المدينتين
$stmt = $pdo->prepare("
    SELECT * FROM trips 
    WHERE from_city = ? AND to_city = ? 
    ORDER BY price, departure_time
");

$stmt->execute([$from, $to]);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['trips' => $trips]);
?>