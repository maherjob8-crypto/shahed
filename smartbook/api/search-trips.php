<?php
// api/search-trips.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

// استخدم $pdo من الـ GLOBALS
if (!isset($GLOBALS['pdo'])) {
    echo json_encode(['status' => 'error', 'message' => 'PDO غير متاح']);
    exit;
}

$pdo = $GLOBALS['pdo'];
$city = $_GET['city'] ?? 'حلب'; // قيمة افتراضية

// بحث بسيط
$stmt = $pdo->prepare("SELECT * FROM trips WHERE from_city LIKE ? LIMIT 5");
$stmt->execute(["%$city%"]);
$trips = $stmt->fetchAll();

echo json_encode([
    'status' => 'success',
    'city' => $city,
    'trips' => $trips
], JSON_UNESCAPED_UNICODE);
?>