<?php
session_start();
require '../db.php';

// Access control
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'driver') {
    header('Location: login.php'); 
    exit;
}

$driver_id = (int)$_SESSION['user_id'];
$message = $_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Initialize variables to avoid undefined warnings
$currentRide = null;
$available = [];
$history = [];
$total_earn = 0;
$avg_rating = 'No ratings yet';
$driverStatus = 'Busy';

/* ───────────── RIDE ACTIONS ───────────── */
if (isset($_GET['accept'])) {
    $ride_id = (int)$_GET['accept'];
    $stmt = $pdo->prepare("UPDATE rides SET driver_id=?, status='accepted', accepted_at=NOW() WHERE id=? AND status='requested' AND driver_id IS NULL");
    $stmt->execute([$driver_id,$ride_id]);
    if ($stmt->rowCount()) {
        $pdo->prepare("UPDATE driver_status SET is_available=0 WHERE driver_id=?")->execute([$driver_id]);
        $_SESSION['message'] = "Ride #$ride_id accepted.";
    } else $_SESSION['message'] = "Ride #$ride_id is no longer available.";
    header('Location: driver_dashboard.php'); exit;
}

if (isset($_GET['reject'])) {
    $ride_id = (int)$_GET['reject'];
    $pdo->prepare("UPDATE rides SET status='rejected', rejected_at=NOW() WHERE id=? AND status='requested' AND driver_id IS NULL")
        ->execute([$ride_id]);
    $_SESSION['message']="Ride #$ride_id rejected.";
    header('Location: driver_dashboard.php'); exit;
}

if (isset($_GET['complete'])) {
    $ride_id = (int)$_GET['complete'];
    $pdo->prepare("UPDATE rides SET status='completed', completed_at=NOW() WHERE id=? AND driver_id=? AND status='accepted'")
        ->execute([$ride_id,$driver_id]);
    $pdo->prepare("UPDATE driver_status SET is_available=1 WHERE driver_id=?")->execute([$driver_id]);
    $_SESSION['message']="Ride #$ride_id completed. You are now available.";
    header('Location: driver_dashboard.php'); exit;
}

if (isset($_GET['delete'])) {
    $ride_id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("UPDATE rides SET driver_deleted=1 WHERE id=? AND driver_id=? AND status='completed'");
    $stmt->execute([$ride_id,$driver_id]);
    $_SESSION['message'] = $stmt->rowCount() ? "Ride #$ride_id hidden." : "Cannot hide ride #$ride_id.";
    header('Location: driver_dashboard.php'); exit;
}

/* ───────────── FETCH DATA ───────────── */
// Current ride
$current = $pdo->prepare("SELECT r.*, u.name AS passenger_name, u.phone AS passenger_phone
                          FROM rides r 
                          JOIN users u ON u.id=r.passenger_id
                          WHERE r.driver_id=? AND r.status IN ('requested','accepted')
                          ORDER BY r.created_at DESC LIMIT 1");
$current->execute([$driver_id]);
$currentRide = $current->fetch(PDO::FETCH_ASSOC);

// Available requests
$available = $pdo->query("SELECT r.*, u.name AS passenger_name, u.phone AS passenger_phone 
                           FROM rides r 
                           JOIN users u ON u.id=r.passenger_id
                           WHERE r.status='requested' AND r.driver_id IS NULL
                           ORDER BY r.created_at ASC")->fetchAll(PDO::FETCH_ASSOC);

// Completed history
$historyStmt = $pdo->prepare("SELECT * FROM rides WHERE driver_id=? AND status='completed' AND driver_deleted=0 ORDER BY completed_at DESC LIMIT 10");
$historyStmt->execute([$driver_id]);
$history = $historyStmt->fetchAll(PDO::FETCH_ASSOC);

// Total earnings
$total_earn_stmt = $pdo->prepare("SELECT COALESCE(SUM(fare),0) FROM rides WHERE driver_id=? AND status='completed'");
$total_earn_stmt->execute([$driver_id]);
$total_earn = $total_earn_stmt->fetchColumn();

// Average rating
$avg_stmt = $pdo->prepare("SELECT ROUND(AVG(rating),2) FROM rides WHERE driver_id=? AND rating IS NOT NULL");
$avg_stmt->execute([$driver_id]);
$avg_rating = $avg_stmt->fetchColumn() ?: 'No ratings yet';

// Driver status
$statusStmt = $pdo->prepare("SELECT is_available FROM driver_status WHERE driver_id=?");
$statusStmt->execute([$driver_id]);
$driverStatus = $statusStmt->fetchColumn() ? 'Available' : 'Busy';

?>

<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css">

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-warning fw-bold">Driver Dashboard</h2>
        <a href="edit_profile.php" class="btn btn-warning fw-bold text-dark">Manage Profile</a>
    </div>

    <?php if($message): ?>
        <div class="alert alert-warning"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">

            <!-- Current Ride -->
            <div class="card shadow-sm mb-4 border-warning">
                <div class="card-header bg-warning fw-bold">Current Ride</div>
                <div class="card-body">
                    <?php if($currentRide): ?>
                        <dl class="row mb-0">
                            <dt class="col-sm-4">Ride ID</dt><dd class="col-sm-8"><?= $currentRide['id'] ?></dd>
                            <dt class="col-sm-4">Pickup</dt><dd class="col-sm-8"><?= htmlspecialchars($currentRide['pickup_location'] ?? '-') ?></dd>
                            <dt class="col-sm-4">Drop-off</dt><dd class="col-sm-8"><?= htmlspecialchars($currentRide['dropoff_location'] ?? '-') ?></dd>
                            <dt class="col-sm-4">Fare</dt><dd class="col-sm-8">Rs <?= number_format($currentRide['fare'] ?? 0,2) ?></dd>
                            <dt class="col-sm-4">Status</dt><dd class="col-sm-8"><?= ucfirst($currentRide['status']) ?></dd>
                            <dt class="col-sm-4">Passenger ☎</dt>
                            <dd class="col-sm-8"><a href="tel:<?= htmlspecialchars($currentRide['passenger_phone']) ?>"><?= htmlspecialchars($currentRide['passenger_phone']) ?></a></dd>
                        </dl>
                        <div class="mt-3">
                            <?php if($currentRide['status']==='requested'): ?>
                                <a class="btn btn-success" href="?accept=<?= $currentRide['id'] ?>">Accept</a>
                                <a class="btn btn-danger ms-2" href="?reject=<?= $currentRide['id'] ?>" onclick="return confirm('Reject ride #<?= $currentRide['id'] ?>?')">Reject</a>
                            <?php elseif($currentRide['status']==='accepted'): ?>
                                <a class="btn btn-dark" href="?complete=<?= $currentRide['id'] ?>" onclick="return confirm('Complete ride #<?= $currentRide['id'] ?>?')">Complete Ride</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <p>No active ride.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Live Map -->
            <?php if($currentRide): ?>
            <div class="card shadow-sm mb-4 border-secondary">
                <div class="card-header bg-dark text-white fw-bold">Live Map</div>
                <div class="card-body p-0"><div id="live-map" style="height:450px;width:100%;"></div></div>
            </div>
            <?php endif; ?>

            <!-- Available Requests -->
            <div class="card shadow-sm mb-4 border-info">
                <div class="card-header bg-info text-white fw-bold">Available Ride Requests</div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead><tr><th>ID</th><th>Pickup</th><th>Drop-off</th><th>Fare</th><th>Passenger</th><th>☎</th><th></th></tr></thead>
                        <tbody>
                        <?php if($available): foreach($available as $r): ?>
                            <tr>
                                <td><?= $r['id'] ?></td>
                                <td><?= htmlspecialchars($r['pickup_location'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($r['dropoff_location'] ?? '-') ?></td>
                                <td>Rs <?= number_format($r['fare'] ?? 0,2) ?></td>
                                <td><?= htmlspecialchars($r['passenger_name']) ?></td>
                                <td><?= htmlspecialchars($r['passenger_phone']) ?></td>
                                <td><a href="?accept=<?= $r['id'] ?>" class="btn btn-success btn-sm">Accept</a></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="7" class="text-center text-muted">No requests</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Completed Rides -->
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning fw-bold">Recent Completed Rides</div>
                <div class="card-body p-0">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-warning"><tr><th>ID</th><th>Pickup</th><th>Drop-off</th><th>Fare</th><th>Completed</th><th>Rating</th><th>Review</th></tr></thead>
                        <tbody>
                        <?php if($history): foreach($history as $h): ?>
                            <tr>
                                <td><?= $h['id'] ?></td>
                                <td><?= htmlspecialchars($h['pickup_location'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($h['dropoff_location'] ?? '-') ?></td>
                                <td>Rs <?= number_format($h['fare'] ?? 0,2) ?></td>
                                <td><?= $h['completed_at'] ?></td>
                                <td><?= $h['rating'] ?? '-' ?></td>
                                <td><?= htmlspecialchars($h['review'] ?? '-') ?></td>
                            </tr>
                        <?php endforeach; else: ?>
                            <tr><td colspan="7" class="text-center text-muted">No history yet.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card shadow-sm mb-4 border-warning">
                <div class="card-header bg-warning fw-bold">Driver Summary</div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between"><strong>Total Earnings</strong><span>Rs <?= number_format($total_earn,2) ?></span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Avg Rating</strong><span><?= $avg_rating ?></span></li>
                        <li class="list-group-item d-flex justify-content-between"><strong>Status</strong><span><?= $driverStatus ?></span></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

<?php if($currentRide): ?>
<script>
// Convert to float
const pickupLat  = parseFloat('<?= $currentRide['pickup_latitude'] ?? 7.8731 ?>');
const pickupLon  = parseFloat('<?= $currentRide['pickup_longitude'] ?? 80.7718 ?>');
const dropoffLat = parseFloat('<?= $currentRide['dropoff_latitude'] ?? 7.8731 ?>');
const dropoffLon = parseFloat('<?= $currentRide['dropoff_longitude'] ?? 80.7718 ?>');

const map = L.map('live-map').setView([pickupLat, pickupLon], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'© OpenStreetMap'}).addTo(map);

// Icons
const driverIcon    = L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/194/194535.png',iconSize:[32,32],iconAnchor:[16,32]});
const passengerIcon = L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/1077/1077114.png',iconSize:[28,28],iconAnchor:[14,28]});
const dropoffIcon   = L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/684/684908.png',iconSize:[32,32],iconAnchor:[16,32]});

// Markers
const pickupMarker  = L.marker([pickupLat,pickupLon],{icon:passengerIcon}).addTo(map).bindPopup('Passenger Pickup');
const dropoffMarker = L.marker([dropoffLat,dropoffLon],{icon:dropoffIcon}).addTo(map).bindPopup('Dropoff Location');
let driverMarker = null;

function updateDriverLocation(){
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(pos=>{
            const ll=[pos.coords.latitude,pos.coords.longitude];
            if(!driverMarker){
                driverMarker = L.marker(ll,{icon:driverIcon}).addTo(map).bindPopup('You (Driver)').openPopup();
            } else driverMarker.setLatLng(ll);

            // Fit map to all markers
            const group = L.featureGroup([pickupMarker,dropoffMarker,driverMarker]);
            map.fitBounds(group.getBounds().pad(0.2));

            // Send location to backend
            fetch('../api/update_driver_location.php',{
                method:'POST',
                headers:{'Content-Type':'application/x-www-form-urlencoded'},
                body:`latitude=${pos.coords.latitude}&longitude=${pos.coords.longitude}`
            }).catch(console.error);
        }, err=>console.error(err));
    }
}

// Initial + interval
updateDriverLocation();
setInterval(updateDriverLocation, 10000);
</script>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
