<?php


require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// ── Parse input ────────────────────────────────────────────────────────────
$data = json_decode(file_get_contents('php://input'), true);

$partner_id       = isset($data['partner_id'])       ? (int) $data['partner_id']       : 0;
$consent_type     = isset($data['consent_type'])     ? trim($data['consent_type'])      : '';
$signature_base64 = isset($data['signature_base64']) ? trim($data['signature_base64'])  : '';

// ── Validate ───────────────────────────────────────────────────────────────
if (!$partner_id) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'partner_id is required']);
    exit;
}

if (!in_array($consent_type, ['general', 'medical', 'diagnosis'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'consent_type must be general, medical, or diagnosis']);
    exit;
}

if (empty($signature_base64)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'signature_base64 is required']);
    exit;
}

// Decode base64 → binary blob
$signature_blob = base64_decode($signature_base64);
if ($signature_blob === false) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid base64 signature data']);
    exit;
}

// ── Map consent_type → DB columns ─────────────────────────────────────────
$field_map = [
    'general'   => ['sign_col' => 'signature',      'status_col' => 'terms_accepted'],
    'medical'   => ['sign_col' => 'medical_sign',   'status_col' => 'medical_consent'],
    'diagnosis' => ['sign_col' => 'diagnosis_sign', 'status_col' => 'diagnosis_consent'],
];

$sign_col   = $field_map[$consent_type]['sign_col'];
$status_col = $field_map[$consent_type]['status_col'];

// ── Check if a row already exists for this partner ─────────────────────────
$checkSql  = "SELECT id FROM clinical_signature WHERE partner_id = ? LIMIT 1";
$checkStmt = mysqli_prepare($conn, $checkSql);
mysqli_stmt_bind_param($checkStmt, 'i', $partner_id);
mysqli_stmt_execute($checkStmt);
mysqli_stmt_store_result($checkStmt);
$rowExists = mysqli_stmt_num_rows($checkStmt) > 0;
mysqli_stmt_close($checkStmt);

try {
    if ($rowExists) {
        // ── UPDATE existing row ────────────────────────────────────────────
        $sql  = "UPDATE clinical_signature
                    SET `{$sign_col}` = ?, `{$status_col}` = 'Accepted', updated_at = NOW()
                  WHERE partner_id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        // blob = 'b' (send_long_data), int = 'i'
        $null = null;
        mysqli_stmt_bind_param($stmt, 'bi', $null, $partner_id);
        mysqli_stmt_send_long_data($stmt, 0, $signature_blob);

    } else {
        // ── INSERT new row ─────────────────────────────────────────────────
        $sql  = "INSERT INTO clinical_signature
                    (partner_id, `{$sign_col}`, `{$status_col}`, created_at)
                 VALUES (?, ?, 'Accepted', NOW())";
        $stmt = mysqli_prepare($conn, $sql);

        $null = null;
        mysqli_stmt_bind_param($stmt, 'ib', $partner_id, $null);
        mysqli_stmt_send_long_data($stmt, 1, $signature_blob);
    }

    $ok = mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    if (!$ok) {
        throw new Exception(mysqli_error($conn));
    }

    echo json_encode([
        'success'      => true,
        'message'      => ucfirst($consent_type) . ' consent saved successfully',
        'partner_id'   => $partner_id,
        'consent_type' => $consent_type,
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage(),
    ]);
}
