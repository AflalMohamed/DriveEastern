<?php
session_start();
require '../db.php';

header('Content-Type: application/json');

// Only allow logged in drivers
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$driver_id = $_SESSION['user_id'];
$latitude = filter_input(INPUT_POST, 'latitude', FILTER_VALIDATE_FLOAT);
$longitude = filter_input(INPUT_POST, 'longitude', FILTER_VALIDATE_FLOAT);

if ($latitude === false || $longitude === false) {
    echo json_encode(['success' => false, 'error' => 'Invalid coordinates']);
    exit;
}

// Upsert driver location
$stmt = $pdo->prepare("INSERT INTO driver_locations (driver_id, latitude, longitude, updated_at) VALUES (?, ?, ?, NOW()) ON DUPLICATE KEY UPDATE latitude = VALUES(latitude), longitude = VALUES(longitude), updated_at = NOW()");
$stmt->execute([$driver_id, $latitude, $longitude]);

echo json_encode(['success' => true]);
