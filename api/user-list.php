<?php

require_once 'config.php';

$sql = "
SELECT id, name
FROM users
WHERE default_company_id = '$companyId'
AND is_active = 1
ORDER BY id DESC

";

$result = mysqli_query($conn, $sql);

$users = [];

while ($row = mysqli_fetch_assoc($result)) {
    $users[] = $row;
}

echo json_encode([
    "ip" => $ip,
    "company_id" => $companyId,
    "users" => $users
]);

mysqli_close($conn);

?>