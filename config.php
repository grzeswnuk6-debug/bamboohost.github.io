<?php
// config.php - ustawienia bazy i admina

$db_host = "sql212.infinityfree.com";
$db_port = 3306;
$db_user = "if0_40578587";
$db_pass = "Sq4euv0Iy0PyUbO";
$db_name = "if0_40578587_XXX";

// Admin credentials (panel)
$admin_user = "v7x0hx";
$admin_pass = "NrL9SMXmmDMmU3S";

$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($conn, "utf8mb4");
?>
