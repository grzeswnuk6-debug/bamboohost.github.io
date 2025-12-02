<?php
require_once "config.php";

if (!isset($_GET['key'])) {
    http_response_code(400);
    echo "NO_KEY";
    exit();
}

$key = trim($_GET['key']);

$stmt = mysqli_prepare($conn, "SELECT id FROM Licence WHERE license_key = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $key);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
$exists = mysqli_stmt_num_rows($stmt) > 0;
mysqli_stmt_close($stmt);

if ($exists) {
    echo "OK";
} else {
    echo "INVALID";
}
?>
