<?php
ini_set('display_errors', 0);
require_once 'config.php';

$mobile = $_GET['mobile'] ?? '';

if (!$mobile) {
    echo json_encode(['exists' => false]);
    exit;
}

$sql = "
    SELECT id FROM partners_partners 
    WHERE mobile = '$mobile' 
    AND company_id = $companyId
    LIMIT 1
";

$result = mysqli_query($conn, $sql);

echo json_encode([
    'exists' => mysqli_num_rows($result) > 0
]);