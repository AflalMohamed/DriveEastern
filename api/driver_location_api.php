<?php
require '../db.php';
header('Content-Type: application/json');

$driver_id = $_GET['driver_id'] ?? null;
if (!$driver_id) {
    echo json_encode(['success' => false, 'error' => 'Missing driver_id']);
    exit;
}

$stmt = $pdo->prepare("SELECT latitude, longitude FROM driver_locations WHERE driver_id = ? ORDER BY updated_at DESC LIMIT 1");
$stmt->execute([$driver_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if ($row) {
    echo json_encode([
        'success' => true,
        'latitude' => floatval($row['latitude']),
        'longitude' => floatval($row['longitude'])
    ]);
} else {
    echo json_encode(['success' => false, 'error' => 'No location found']);
}
