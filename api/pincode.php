<?php

require_once 'config.php';

$pincode = $_GET['pincode'] ?? '';

if (!$pincode) {

    echo json_encode([
        "success" => false,
        "message" => "Pincode required"
    ]);

    exit();
}

$url = "https://api.postalpincode.in/pincode/$pincode";

$response = file_get_contents($url);

$data = json_decode($response, true);

if (
    empty($data[0]['PostOffice'])
) {

    echo json_encode([
        "success" => false,
        "message" => "No data found"
    ]);

    exit();
}

$postOffice = $data[0]['PostOffice'][0];

echo json_encode([
    "success" => true,

    "district" => $postOffice['District'] ?? '',
    "state" => $postOffice['State'] ?? '',

    "city" => $postOffice['Division'] ?? '',

    "areas" => array_map(function ($item) {
        return $item['Name'];
    }, $data[0]['PostOffice'])
]);