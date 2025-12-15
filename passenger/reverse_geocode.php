<?php
header('Content-Type: application/json');

$lat = $_GET['lat'] ?? null;
$lon = $_GET['lon'] ?? null;

if(!$lat || !$lon){
    echo json_encode(['success'=>false]);
    exit;
}

$lat = floatval($lat);
$lon = floatval($lon);

try {
    $url = "https://nominatim.openstreetmap.org/reverse?format=json&lat={$lat}&lon={$lon}&zoom=18&addressdetails=1";
    
    $opts = [
        "http" => [
            "method" => "GET",
            "header" => "User-Agent: DriveEasternApp/1.0\r\n"
        ]
    ];
    $context = stream_context_create($opts);
    $result = file_get_contents($url, false, $context);
    $data = json_decode($result, true);

    if(isset($data['display_name'])){
        echo json_encode(['success'=>true, 'display_name'=>$data['display_name']]);
    } else {
        echo json_encode(['success'=>false]);
    }
} catch(Exception $e){
    echo json_encode(['success'=>false]);
}
