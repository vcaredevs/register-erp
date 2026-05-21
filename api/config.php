<?php

/*
|--------------------------------------------------------------------------
| HEADERS
|--------------------------------------------------------------------------
*/

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

/*
|--------------------------------------------------------------------------
| HANDLE PREFLIGHT
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/*
|--------------------------------------------------------------------------
| DATABASE CONNECTION
|--------------------------------------------------------------------------
*/

$host = "localhost";
$user = "erp_user";
$password = "U\$eRB!gR0ckDB@2026";
$database = "beta_erp_db";

$conn = mysqli_connect($host, $user, $password, $database);
print_r($conn);
if (!$conn) {

    echo json_encode([
        "success" => false,
        "message" => "Database connection failed"
    ]);

    exit();
}

/*
|--------------------------------------------------------------------------
| COMPANY ID FROM IP
|--------------------------------------------------------------------------
*/
// ── Branch IP mapping ──────────────────────────────────────────
$ipBranchMap = [
    1 => ['106.51.1.253', '106.51.1.254', '192.168.1.10'],  // Corp 
    2 => ['106.51.1.255', '106.51.1.100'],                   // Chennai 
    3 => ['106.51.1.251', '106.51.1.252', '192.168.1.30'],  // Bangalore
    4 => ['192.168.1.20', '192.168.1.21', '192.168.1.22'],  // Hyderabad
];

// ── Detect companyId from IP ───────────────────────────────────
// $ip        = $_SERVER['REMOTE_ADDR'];
$ip = '106.51.1.255';
$companyId = 1; // default fallback

foreach ($ipBranchMap as $company => $ips) {
    if (in_array($ip, $ips)) {
        $companyId = $company;
        break;
    }
}


/*
|--------------------------------------------------------------------------
| GENERATE CLIENT CODE
|--------------------------------------------------------------------------
*/

function generateCode($conn, $state_id, $companyId = 1)
{
    // PREFIX BASED ON COMPANY ID (IP-based branch) — takes priority
    $prefixMap = [
        1 => 'VCLTCOR',   // Corporate
        2 => 'VCLTCHE',   // Tamil Nadu / Chennai
        3 => 'VCLTBLR',   // Karnataka / Bangalore  
        4 => 'VCLTHYD',   // Telangana / Hyderabad
    ];

    // Use company-based prefix first, fall back to state_id
    if (isset($prefixMap[$companyId])) {
        $prefix = $prefixMap[$companyId];
    } elseif ($state_id == 607) {
        $prefix = 'VCLTCHE';
    } elseif ($state_id == 593) {
        $prefix = 'VCLTBLR';
    } elseif ($state_id == 608) {
        $prefix = 'VCLTHYD';
    } else {
        $prefix = 'VCL';
    }

    // rest of function stays exactly the same...
    $currentYear = date('Y');
    $nextYear    = date('Y', strtotime('+1 year'));
    $fy          = substr($currentYear, -2) . substr($nextYear, -2);
    $month       = date('m');
    $day         = date('d');
    $ay          = $fy . $month . $day;
    $length      = 6;

    $sql = "
        SELECT code
        FROM clinical_clients
        WHERE code LIKE '$prefix$ay%'
        ORDER BY code DESC
        LIMIT 1
    ";

    $result   = mysqli_query($conn, $sql);
    $lastCode = null;

    if ($row = mysqli_fetch_assoc($result)) {
        $lastCode = $row['code'];
    }

    $serial = !$lastCode ? 1 : intval(substr($lastCode, -$length)) + 1;

    return $prefix . $ay . str_pad($serial, $length, '0', STR_PAD_LEFT);
}


/*
|--------------------------------------------------------------------------
| GENERATE QR URL
|--------------------------------------------------------------------------
*/

function generateQRCode($mobile)
{
    $encoded = base64_encode($mobile);

    return 'https://customer.vcarecoe.com?query=' . $encoded;
}