<?php

require_once 'config.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

$search = isset($_GET['search'])
    ? mysqli_real_escape_string($conn, trim($_GET['search']))
    : '';

$offset = ($page - 1) * $limit;


// 🔹 COMMON WHERE
$where = "
WHERE partners_partners.sub_type = 'customer'
AND clinical_clients.branch_id = $companyId
";


// 🔍 SEARCH CONDITION
if (!empty($search)) {
    $where .= "
    AND (
        partners_partners.name LIKE '%$search%'
        OR partners_partners.mobile LIKE '%$search%'
       
    )
    ";
}


// 🔹 COUNT QUERY
$countQuery = "
SELECT COUNT(*) as total
FROM clinical_clients
JOIN partners_partners
ON clinical_clients.partner_id = partners_partners.id
$where
";

$countResult = mysqli_query($conn, $countQuery);

if (!$countResult) {
    echo json_encode([
        'success' => false,
        'message' => mysqli_error($conn)
    ]);
    exit;
}

$totalRows = mysqli_fetch_assoc($countResult)['total'];


// 🔹 MAIN QUERY
$sql = "
SELECT
    clinical_clients.*,
    partners_partners.name,
    partners_partners.mobile
FROM clinical_clients
JOIN partners_partners
ON clinical_clients.partner_id = partners_partners.id
$where
ORDER BY clinical_clients.id DESC
LIMIT $limit OFFSET $offset
";

$result = mysqli_query($conn, $sql);

if (!$result) {
    echo json_encode([
        'success' => false,
        'message' => mysqli_error($conn)
    ]);
    exit;
}

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode([
    "success" => true,
    "data" => $users,
    "total" => (int)$totalRows,
    "page" => $page,
    "limit" => $limit,
    "totalPages" => ceil($totalRows / $limit)
]);

mysqli_close($conn);

?>