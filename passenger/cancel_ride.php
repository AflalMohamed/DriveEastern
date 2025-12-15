<?php
session_start();
require '../db.php';

// Ensure passenger is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'passenger') {
    header('Location: login.php');
    exit;
}

$passenger_id = $_SESSION['user_id'];

// Validate ride ID from POST or GET
$ride_id = $_POST['ride_id'] ?? $_GET['id'] ?? null;

if (!$ride_id || !is_numeric($ride_id)) {
    $_SESSION['message'] = 'Invalid ride ID.';
    header('Location: passenger_dashboard.php');
    exit;
}

$ride_id = (int)$ride_id;

try {
    // Fetch the ride
    $stmt = $pdo->prepare("
        SELECT * 
        FROM rides 
        WHERE id = ? AND passenger_id = ? AND status IN ('requested','accepted')
        LIMIT 1
    ");
    $stmt->execute([$ride_id, $passenger_id]);
    $ride = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$ride) {
        $_SESSION['message'] = 'Ride cannot be canceled or does not exist.';
        header('Location: passenger_dashboard.php');
        exit;
    }

    // Cancel the ride
    $update = $pdo->prepare("UPDATE rides SET status = 'canceled' WHERE id = ?");
    $update->execute([$ride_id]);

    // Make driver available again if assigned
    if (!empty($ride['driver_id'])) {
        $stmt2 = $pdo->prepare("UPDATE driver_status SET is_available = 1 WHERE driver_id = ?");
        $stmt2->execute([$ride['driver_id']]);
    }

    $_SESSION['message'] = "Ride #$ride_id has been successfully canceled.";
    header('Location: passenger_dashboard.php');
    exit;

} catch (PDOException $e) {
    $_SESSION['message'] = 'An error occurred while canceling the ride.';
    header('Location: passenger_dashboard.php');
    exit;
}
