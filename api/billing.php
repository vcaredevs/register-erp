<?php
/**
 * get-client-billing.php
 * GET /api/get-client-billing.php?partner_id=123
 *
 * accounts_account_move_lines columns (from screenshot):
 *   move_id, name, display_type, quantity, price_unit,
 *   price_subtotal, price_total, product_id
 */

ini_set('display_errors', 0);
error_reporting(E_ALL);

require_once 'config.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$partner_id = isset($_GET['partner_id']) ? (int) $_GET['partner_id'] : 0;

if (!$partner_id) {
    echo json_encode(['success' => false, 'message' => 'partner_id is required']);
    exit;
}

// ── Step 1: Fetch invoices ─────────────────────────────────────────────────
$invoiceSql = "
    SELECT
        m.id,
        m.name            AS invoice_number,
        m.invoice_date    AS date,
        m.payment_state,
        m.amount_total    AS total,
        m.amount_residual AS due,
        m.amount_tax      AS tax,
        m.state
    FROM accounts_account_moves m
    WHERE
        m.partner_id = $partner_id
        AND m.move_type IN ('out_invoice', 'out_refund')
        AND m.state != 'cancel'
    ORDER BY m.invoice_date DESC
";

$invoiceResult = mysqli_query($conn, $invoiceSql);

if (!$invoiceResult) {
    echo json_encode(['success' => false, 'message' => mysqli_error($conn)]);
    exit;
}

$invoices = [];

while ($inv = mysqli_fetch_assoc($invoiceResult)) {
    $invId = (int) $inv['id'];

    // ── Step 2: Fetch line items from accounts_account_move_lines ─────────
    // display_type = 'product' filters actual product lines
    // (excludes notes, sections, tax lines etc.)
    $linesSql = "
        SELECT
            l.name,
            l.quantity,
            l.price_unit      AS price,
            l.price_subtotal  AS subtotal,
            l.price_total     AS total_with_tax,
            l.product_id,
             COALESCE(p.type, 'goods') AS type
    FROM accounts_account_move_lines l
    LEFT JOIN products_products p ON p.id = l.product_id
    WHERE
            l.move_id = $invId
            AND l.display_type = 'product'
        ORDER BY l.id ASC
    ";

    $linesResult = mysqli_query($conn, $linesSql);

    $items = [];
    if ($linesResult) {
        while ($line = mysqli_fetch_assoc($linesResult)) {
            $items[] = [
                'name'     => $line['name'] ?: '—',
                'type'     => $line['type'],
                'price'    => $line['price'],
                'quantity' => $line['quantity'],
                'subtotal' => $line['subtotal'],
            ];
        }
    }

    $invoices[] = [
        'id'             => $invId,
        'invoice_number' => $inv['invoice_number'] ?: '—',
        'date'           => $inv['date']            ?: '—',
        'payment_status' => $inv['payment_state']   ?? 'not_paid',
        'total'          => $inv['total'],
        'due'            => $inv['due'],
        'tax'            => $inv['tax'],
        'items'          => $items,
    ];
}

echo json_encode([
    'success' => true,
    'data'    => $invoices,
]);
