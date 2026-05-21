<?php
require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$id = $_GET['id'] ?? '';

if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Client ID is required']);
    exit;
}

$sql = "
    SELECT
    cc.id AS clinical_client_id,
        cc.code,
        cc.partner_id,
        cc.gender,
        cc.date_of_birth,
        cc.age,
        cc.district,
        cc.marital_status,
        cc.status,
        cc.source,
        cc.created_at,
        cc.updated_at,

        pp.name,
        pp.email,
        pp.mobile,
        pp.job_title,
        pp.tax_id,
        pp.street1,
        pp.street2,
        pp.city,
        pp.zip,
        pp.state_id

    FROM clinical_clients cc
    JOIN partners_partners pp ON pp.id = cc.partner_id

    WHERE cc.code = '$id'
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => mysqli_error($conn)
    ]);
    exit;
}

$client = mysqli_fetch_assoc($result);

if (!$client) {
    echo json_encode([
        'success' => false,
        'message' => 'Client not found'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'data'    => $client
]);