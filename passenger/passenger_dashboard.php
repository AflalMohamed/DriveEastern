<?php
session_start();
require '../db.php';

// Logout
if(isset($_GET['action']) && $_GET['action']=='logout'){
    session_destroy();
    header('Location: login.php'); exit;
}

// Passenger authentication
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='passenger'){
    header('Location: login.php'); exit;
}

$passenger_id=$_SESSION['user_id'];
$name=$_SESSION['name'] ?? 'Passenger';
$message=$_SESSION['message'] ?? '';
unset($_SESSION['message']);

// Fare info
try {
    $fare_per_km=(float)$pdo->query("SELECT price FROM fare_price WHERE id=1")->fetchColumn();
    $minimum_fare=100.0;
} catch (PDOException $e){
    $fare_per_km=60.0; $minimum_fare=100.0;
}

// Current ride
$currentRide=$pdo->prepare("
    SELECT r.*, u.name AS driver_name, r.driver_id 
    FROM rides r 
    LEFT JOIN users u ON r.driver_id=u.id 
    WHERE r.passenger_id=? AND r.status IN ('requested','accepted') 
    ORDER BY r.created_at DESC LIMIT 1
");
$currentRide->execute([$passenger_id]); 
$currentRide=$currentRide->fetch(PDO::FETCH_ASSOC);

// Ride history
$history=$pdo->prepare("SELECT * FROM rides WHERE passenger_id=? ORDER BY created_at DESC LIMIT 5");
$history->execute([$passenger_id]); 
$rides=$history->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Passenger Dashboard</title>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css"/>
</head>
<body class="bg-gray-100 font-sans">

<header class="bg-gray-800 text-white shadow mb-6">
    <div class="container mx-auto flex justify-between items-center p-4">
        <h1 class="text-xl font-bold">Drive Eastern</h1>
        <nav class="space-x-4">
            <a href="passenger_dashboard.php" class="hover:underline">Dashboard</a>
            <a href="manage_profile.php" class="hover:underline">Profile</a>
            <a href="../logout.php" class="hover:underline">Logout</a>
        </nav>
    </div>
</header>

<div class="container mx-auto p-4">

    <?php if($message): ?>
        <div class="bg-blue-100 text-blue-800 p-3 rounded mb-4 shadow"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <div class="mb-4 text-lg font-semibold text-gray-700">Welcome, <?= htmlspecialchars($name) ?>!</div>

    <!-- Book Ride -->
    <div class="bg-white shadow-lg rounded-lg mb-6 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-green-500 to-green-700 text-white font-bold text-lg">Book a New Ride</div>
        <button id="locate-btn" class="bg-blue-600 text-white px-3 py-1 m-4 rounded hover:bg-blue-500">
            Use My Current Location
        </button>
        <div id="book-ride-map" class="h-96 w-full"></div>
        <div class="p-4">
            <form method="POST" action="book_ride.php" class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="hidden" id="pickup_lat" name="pickup_lat">
                <input type="hidden" id="pickup_lon" name="pickup_lon">
                <input type="hidden" id="dropoff_lat" name="dropoff_lat">
                <input type="hidden" id="dropoff_lon" name="dropoff_lon">
                <input type="text" id="pickup_location" name="pickup_location" readonly placeholder="Pickup Location" class="border p-2 rounded shadow-sm">
                <input type="text" id="dropoff_location" name="dropoff_location" readonly placeholder="Dropoff Location" class="border p-2 rounded shadow-sm">
                <input type="text" id="distance" name="distance" readonly placeholder="Distance & Fare" class="border p-2 rounded shadow-sm">
                <button type="submit" class="bg-green-600 text-white rounded shadow px-4 py-2 hover:bg-green-500">Book Ride</button>
            </form>
        </div>
    </div>

    <!-- Live Ride -->
    <?php if($currentRide): ?>
    <div class="bg-white shadow-lg rounded-lg mb-6 overflow-hidden">
        <div class="p-4 bg-gradient-to-r from-blue-500 to-blue-700 text-white font-bold flex justify-between items-center">
            <span>Live Ride – Driver: <?= htmlspecialchars($currentRide['driver_name'] ?? 'Pending') ?></span>
            <form method="POST" action="cancel_ride.php">
                <input type="hidden" name="ride_id" value="<?= $currentRide['id'] ?>">
                <button type="submit" class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-500">Cancel Ride</button>
            </form>
        </div>
        <div id="live-ride-map" class="h-96 w-full"></div>
    </div>
    <?php endif; ?>

    <!-- Ride History -->
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="p-4 bg-gray-700 text-white font-bold text-lg">Recent Rides</div>
        <div class="p-4 space-y-3">
            <?php if($rides): foreach($rides as $r): ?>
                <div class="border rounded-lg p-3 bg-gray-50 shadow-sm flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-700 font-semibold"><?= htmlspecialchars($r['pickup_location']) ?> → <?= htmlspecialchars($r['dropoff_location']) ?></div>
                    <div class="text-gray-700 font-semibold">Rs.<?= number_format($r['fare'],2) ?></div>
                    <div class="flex items-center space-x-2 mt-2 md:mt-0">
                        <div class="text-sm text-gray-500"><?= ucfirst($r['status']) ?> – <?= htmlspecialchars($r['created_at']) ?></div>
                        <?php if($r['status']=='completed'): ?>
                            <form method="POST" action="rate_ride.php" class="flex items-center">
                                <input type="hidden" name="ride_id" value="<?= $r['id'] ?>">
                                <select name="rating" class="border p-1 rounded mr-2">
                                    <option value="">Rate</option>
                                    <option value="1">1⭐</option>
                                    <option value="2">2⭐</option>
                                    <option value="3">3⭐</option>
                                    <option value="4">4⭐</option>
                                    <option value="5">5⭐</option>
                                </select>
                                <button type="submit" class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-400">Submit</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; else: ?>
                <div class="text-gray-500">No rides yet.</div>
            <?php endif; ?>
        </div>
    </div>

</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
// --- Initialize Booking Map ---
const bookMap = L.map('book-ride-map').setView([7.8381,81.5567],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(bookMap);

let pickupMarker, dropoffMarker, pickupCoords=null, dropoffCoords=null;

const distanceInput = document.getElementById('distance');
const pickupLatInput = document.getElementById('pickup_lat');
const pickupLonInput = document.getElementById('pickup_lon');
const dropoffLatInput = document.getElementById('dropoff_lat');
const dropoffLonInput = document.getElementById('dropoff_lon');
const pickupLocationInput = document.getElementById('pickup_location');
const dropoffLocationInput = document.getElementById('dropoff_location');

const farePerKm = <?= $fare_per_km ?>;
const minimumFare = <?= $minimum_fare ?>;

// Haversine formula
function haversineDistance(lat1, lon1, lat2, lon2){
    const R=6371;
    const dLat=(lat2-lat1)*(Math.PI/180);
    const dLon=(lon2-lon1)*(Math.PI/180);
    const a=Math.sin(dLat/2)**2 + Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*Math.sin(dLon/2)**2;
    return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}

// Reverse geocode via PHP proxy
async function reverseGeocode(lat,lng){
    try{
        const res = await fetch(`reverse_geocode.php?lat=${lat}&lon=${lng}`);
        const data = await res.json();
        return data.success ? data.display_name : `Lat:${lat.toFixed(4)},Lng:${lng.toFixed(4)}`;
    } catch(e){
        return `Lat:${lat.toFixed(4)},Lng:${lng.toFixed(4)}`;
    }
}


// Update pickup marker
async function updatePickup(coords){
    if(pickupMarker) bookMap.removeLayer(pickupMarker);
    const name = await reverseGeocode(coords.lat, coords.lng);
    pickupMarker = L.marker(coords).addTo(bookMap).bindPopup('Pickup: '+name).openPopup();
    pickupCoords = coords;
    pickupLatInput.value = coords.lat;
    pickupLonInput.value = coords.lng;
    pickupLocationInput.value = name;
    updateDistanceAndFare();
}

// Update dropoff marker
async function updateDropoff(coords){
    if(dropoffMarker) bookMap.removeLayer(dropoffMarker);
    const name = await reverseGeocode(coords.lat, coords.lng);
    dropoffMarker = L.marker(coords).addTo(bookMap).bindPopup('Dropoff: '+name).openPopup();
    dropoffCoords = coords;
    dropoffLatInput.value = coords.lat;
    dropoffLonInput.value = coords.lng;
    dropoffLocationInput.value = name;
    updateDistanceAndFare();
}

// Calculate distance & fare
function updateDistanceAndFare(){
    if(pickupCoords && dropoffCoords){
        const km = haversineDistance(pickupCoords.lat, pickupCoords.lng, dropoffCoords.lat, dropoffCoords.lng);
        const fare = Math.max(minimumFare, Math.round(km*farePerKm));
        distanceInput.value = km.toFixed(1)+' km | Fare: Rs.'+fare;
    }
}

// Geocoder search
const geocoder=L.Control.Geocoder.nominatim();
L.Control.geocoder({position:'topleft',placeholder:'Pickup Search',collapsed:false,geocoder:geocoder,defaultMarkGeocode:false})
    .on('markgeocode',e=>{bookMap.setView(e.geocode.center,15); updatePickup(e.geocode.center)}).addTo(bookMap);
L.Control.geocoder({position:'topright',placeholder:'Dropoff Search',collapsed:false,geocoder:geocoder,defaultMarkGeocode:false})
    .on('markgeocode',e=>{bookMap.setView(e.geocode.center,15); updateDropoff(e.geocode.center)}).addTo(bookMap);

// Map click toggle
let selectingPickup = true;
bookMap.on('click', e=>{
    selectingPickup ? updatePickup(e.latlng) : updateDropoff(e.latlng);
    selectingPickup = !selectingPickup;
});

// Current location button
document.getElementById('locate-btn').addEventListener('click', ()=>{
    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(pos=>{
            const coords={lat:pos.coords.latitude,lng:pos.coords.longitude};
            bookMap.setView(coords,15);
            updatePickup(coords);
        }, ()=>{ alert('Could not get location'); });
    } else alert('Geolocation not supported');
});

// --- Live Ride Map ---
<?php if($currentRide): ?>
const liveMap = L.map('live-ride-map').setView([7.8381,81.5567],12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(liveMap);

const driverIcon = L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/194/194535.png',iconSize:[32,32],iconAnchor:[16,32]});
const passengerIcon = L.icon({iconUrl:'https://cdn-icons-png.flaticon.com/512/1077/1077114.png',iconSize:[28,28],iconAnchor:[14,28]});
let driverMarker, passengerMarker;

// Live update
async function updateLive(){
    try{
        const res = await fetch('../api/driver_location_api.php?driver_id=<?= (int)$currentRide['driver_id'] ?>');
        const data = await res.json();
        if(data.success){
            const pos=[data.latitude,data.longitude];
            const name = await reverseGeocode(pos[0], pos[1]);
            if(!driverMarker) driverMarker = L.marker(pos,{icon:driverIcon}).addTo(liveMap).bindPopup('Driver: '+name);
            else{ driverMarker.setLatLng(pos); driverMarker.setPopupContent('Driver: '+name); }
        }
    } catch(e){ console.error(e); }

    if(navigator.geolocation){
        navigator.geolocation.getCurrentPosition(async pos=>{
            const loc=[pos.coords.latitude,pos.coords.longitude];
            const name = await reverseGeocode(loc[0], loc[1]);
            if(!passengerMarker) passengerMarker = L.marker(loc,{icon:passengerIcon}).addTo(liveMap).bindPopup('You: '+name);
            else{ passengerMarker.setLatLng(loc); passengerMarker.setPopupContent('You: '+name); }
        });
    }

    const group=L.featureGroup([driverMarker,passengerMarker].filter(Boolean));
    if(group.getLayers().length>0) liveMap.fitBounds(group.getBounds().pad(0.2));
}

updateLive();
setInterval(updateLive,10000);
<?php endif; ?>
</script>

</body>
</html>
