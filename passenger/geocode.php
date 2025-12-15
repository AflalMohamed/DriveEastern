<?php
// geocode.php
if(!isset($_GET['lat']) || !isset($_GET['lon'])){
    echo json_encode(['display_name'=>'Unknown Place']);
    exit;
}

$lat = $_GET['lat'];
$lon = $_GET['lon'];

$url = "https://nominatim.openstreetmap.org/reverse?format=json&lat=$lat&lon=$lon&zoom=18&addressdetails=1";

$opts = [
    "http" => [
        "method" => "GET",
        "header" => "User-Agent: DriveEasternApp/1.0 (driveeastern@example.com)\r\n" .
                    "Referer: http://yourdomain.com\r\n"
    ]
];
$context = stream_context_create($opts);

$data = file_get_contents($url, false, $context);
if($data){
    $json = json_decode($data,true);
    echo json_encode(['display_name'=>$json['display_name'] ?? 'Unknown Place']);
} else {
    echo json_encode(['display_name'=>'Unknown Place']);
}
