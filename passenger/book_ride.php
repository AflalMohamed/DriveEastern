<?php
session_start();
require '../db.php';

// Passenger authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='passenger'){
    header('Location: login.php'); exit;
}

$passenger_id = $_SESSION['user_id'];

// Get POST data
$pickup_lat = $_POST['pickup_lat'] ?? null;
$pickup_lon = $_POST['pickup_lon'] ?? null;
$dropoff_lat = $_POST['dropoff_lat'] ?? null;
$dropoff_lon = $_POST['dropoff_lon'] ?? null;
$pickup_location = $_POST['pickup_location'] ?? '';
$dropoff_location = $_POST['dropoff_location'] ?? '';
$distanceFare = $_POST['distance'] ?? '';

if(!$pickup_lat || !$pickup_lon || !$dropoff_lat || !$dropoff_lon){
    $_SESSION['message'] = "Pickup and Dropoff locations are required!";
    header("Location: passenger_dashboard.php"); exit;
}

// Extract fare from distance input (e.g., "5 km | Fare: Rs.300")
preg_match('/Fare: Rs\.(\d+)/', $distanceFare, $matches);
$fare = $matches[1] ?? 100;

// Insert ride
$stmt = $pdo->prepare("INSERT INTO rides 
(passenger_id, pickup_location, dropoff_location, pickup_lat, pickup_lon, dropoff_lat, dropoff_lon, fare, status, created_at) 
VALUES (?,?,?,?,?,?,?,?, 'requested', NOW())");
$stmt->execute([$passenger_id, $pickup_location, $dropoff_location, $pickup_lat, $pickup_lon, $dropoff_lat, $dropoff_lon, $fare]);
$ride_id = $pdo->lastInsertId();

// Notify all drivers (assuming 'driver' role in users table)
$drivers = $pdo->query("SELECT id FROM users WHERE role='driver'")->fetchAll(PDO::FETCH_COLUMN);

// Prepare notifications
$notif_stmt = $pdo->prepare("INSERT INTO notifications (user_id, ride_id, message, is_read, created_at) VALUES (?, ?, ?, 0, NOW())");

foreach($drivers as $driver_id){
    $notif_msg = "New ride request from passenger ID $passenger_id";
    $notif_stmt->execute([$driver_id, $ride_id, $notif_msg]);
}

$_SESSION['message'] = "Ride requested successfully! All drivers have been notified.";
header("Location: passenger_dashboard.php");
exit;
