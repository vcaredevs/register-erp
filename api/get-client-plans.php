<?php
/**
 * get-client-plans.php
 * GET /api/get-client-plans.php?client_id=123
 *
 * Tables used:
 *   clinical_treatment_plans    → plans (client_id FK)
 *   clinical_treatment_sessions → sessions (plan_id FK)
 */

ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

$client_id = isset($_GET['client_id']) ? (int) $_GET['client_id'] : 0;

if (!$client_id) {
    echo json_encode(['success' => false, 'message' => 'client_id is required']);
    exit;
}

// ── Fetch plans ────────────────────────────────────────────────────────────
$plansSql = "
    SELECT
        p.id,
        p.plan_number,
        p.status,
        p.plan_type,
        p.start_date,
        p.expected_end_date,
        p.created_at,
        p.updated_at
    FROM clinical_treatment_plans p
    WHERE p.client_id = $client_id
    ORDER BY p.created_at DESC
";

$plansResult = mysqli_query($conn, $plansSql);

if (!$plansResult) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

$plans = [];

while ($plan = mysqli_fetch_assoc($plansResult)) {
    $planId = (int) $plan['id'];

    // ── Fetch sessions for each plan ───────────────────────────────────────
    $sessionsSql = "
        SELECT
            s.id,
            s.session_number,
            s.scheduled_date,
            s.status,
            s.created_at
        FROM clinical_treatment_sessions s
        WHERE s.plan_id = $planId
        ORDER BY s.session_number ASC
    ";

    $sessionsResult = mysqli_query($conn, $sessionsSql);

    $sessions = [];
    $total    = 0;
    $done     = 0;

    if ($sessionsResult) {
        while ($ses = mysqli_fetch_assoc($sessionsResult)) {
            $total++;
            if (in_array($ses['status'], ['completed'])) {
                $done++;
            }
            $sessions[] = [
                'id'             => $ses['id'],
                'session_number' => $ses['session_number'],
                'scheduled_date' => $ses['scheduled_date'],
                'status'         => $ses['status'],
                'notes' => $ses['notes'] ?? null,
                'created_at'     => $ses['created_at'],
            ];
        }
    }

    $plans[] = [
        'id'              => $planId,
        'plan_number'     => $plan['plan_number'],
        'plan_type'       => $plan['plan_type'],
        'status'          => $plan['status'],
        'start_date'      => $plan['start_date'],
        'expected_end_date'        => $plan['expected_end_date'],
        'created_at'      => $plan['created_at'],
        'sessions_total'  => $total,
        'sessions_done'   => $done,
        'sessions'        => $sessions,
    ];
}

echo json_encode([
    'success' => true,
    'data'    => $plans,
]);