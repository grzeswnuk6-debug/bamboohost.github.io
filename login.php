<?php
session_start();
require_once "config.php";

if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header("Location: index.php");
    exit();
}

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass  = trim($_POST['password'] ?? '');

    if ($login === $admin_user && $pass === $admin_pass) {
        session_regenerate_id(true);
        $_SESSION['admin'] = true;
        header("Location: index.php");
        exit();
    } else {
        $error = "Zły login lub hasło.";
    }
}
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<title>Logowanie - Panel Licencji</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="bg">
<div class="card login-card">
    <h2>Logowanie</h2>
    <form method="post">
        <input name="login" placeholder="Login" required>
        <input name="password" type="password" placeholder="Hasło" required>
        <div class="row">
            <button type="submit" class="btn">Zaloguj</button>
        </div>
    </form>
    <?php if ($error): ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
</div>
</body>
</html>
