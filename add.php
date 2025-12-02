<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $license = trim($_POST['license'] ?? '');
    if ($license !== '') {
        $ip = $_SERVER['REMOTE_ADDR'] ?? '';
        $stmt = mysqli_prepare($conn, "INSERT INTO Licence (license_key, ip) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "ss", $license, $ip);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
header("Location: index.php");
exit();
