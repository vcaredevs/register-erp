<?php

require_once 'config.php';

$countryId =104;

$sql = "
SELECT id, name
FROM states
WHERE country_id = '$countryId'
ORDER BY name ASC
";

$result = mysqli_query($conn, $sql);

$states = [];

while($row = mysqli_fetch_assoc($result)) {
    $states[] = $row;
}

echo json_encode($states);