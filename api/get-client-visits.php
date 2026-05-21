<?php
/**
 * get-client-visits.php
 * GET /api/get-client-visits.php?client_id=123
 *
 * Table: clinical_visits
 *   client_id, visit_date, status, visit_number, token_number,
 *   payment_status, notes, diagnosis, complaints, concerns,
 *   goals, services, products, created_at
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

$client_id = isset($_GET['client_id']) ? (int) $_GET['client_id'] : 0;

if (!$client_id) {
    echo json_encode(['success' => false, 'message' => 'client_id is required']);
    exit;
}

$sql = "
    SELECT
        v.id,
        v.visit_number,
        v.token_number,
        v.visit_date,
        v.status,
       
        v.notes,
        v.diagnosis,
        v.complaints,
        v.concerns,
        v.goals,
        v.services,
        v.products,
        v.created_at,
        v.updated_at
    FROM clinical_visits v
    WHERE v.client_id = $client_id
    ORDER BY v.visit_date DESC
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

$visits = [];
while ($row = mysqli_fetch_assoc($result)) {
    $visits[] = $row;
}

echo json_encode([
    'success' => true,
    'total'   => count($visits),
    'data'    => $visits,
]);