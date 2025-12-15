<?php
require '../db.php';

header('Content-Type: application/json');

$driver_id = $_GET['driver_id'] ?? null;
if (!$driver_id) {
    echo json_encode(['error' => 'Missing driver_id']);
    exit;
}

$stmt = $pdo->prepare("SELECT latitude, longitude FROM driver_locations WHERE driver_id = ? ORDER BY updated_at DESC LIMIT 1");
$stmt->execute([$driver_id]);
$loc = $stmt->fetch(PDO::FETCH_ASSOC);

if ($loc) {
    echo json_encode($loc);
} else {
    echo json_encode(['latitude' => null, 'longitude' => null]);
}
