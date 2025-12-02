<?php
session_start();
require_once "config.php";
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: login.php");
    exit();
}

// stats
$totalQ = mysqli_query($conn, "SELECT COUNT(*) AS c FROM Licence");
$totalR = mysqli_fetch_assoc($totalQ);
$total = intval($totalR['c'] ?? 0);

$usedQ = mysqli_query($conn, "SELECT COUNT(*) AS c FROM Licence WHERE ip IS NOT NULL AND ip <> ''");
$usedR = mysqli_fetch_assoc($usedQ);
$used = intval($usedR['c'] ?? 0);

// search / fetch
$search = trim($_GET['search'] ?? "");
if ($search !== "") {
    $stmt = mysqli_prepare($conn, "SELECT id, license_key, ip, created_at FROM Licence WHERE license_key LIKE CONCAT('%', ?, '%') ORDER BY id DESC");
    mysqli_stmt_bind_param($stmt, "s", $search);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
} else {
    $res = mysqli_query($conn, "SELECT id, license_key, ip, created_at FROM Licence ORDER BY id DESC");
}
?>
<!doctype html>
<html lang="pl">
<head>
<meta charset="utf-8">
<title>Panel Licencji</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="topbar">
    <div class="brand">Panel Licencji</div>
    <div class="right"><a class="btn small" href="logout.php">Wyloguj</a></div>
</div>
<div class="container">
    <div class="card">
        <h3>Statystyki</h3>
        <div class="stats">Łącznie: <b><?php echo $total ?></b> &nbsp;|&nbsp; Używane (z IP): <b><?php echo $used ?></b></div>
    </div>

    <div class="card">
        <h3>Dodaj licencję</h3>
        <form method="post" action="add.php" class="form-inline">
            <input name="license" placeholder="Wpisz klucz licencji" required>
            <button class="btn">Dodaj</button>
        </form>
    </div>

    <div class="card">
        <h3>Wyszukaj</h3>
        <form method="get" action="index.php" class="form-inline">
            <input name="search" value="<?php echo htmlspecialchars($search); ?>" placeholder="Szukaj po kluczu">
            <button class="btn">Szukaj</button>
            <button type="button" class="btn ghost" onclick="window.location='index.php'">Reset</button>
        </form>
    </div>

    <div class="card">
        <h3>Lista licencji</h3>
        <table class="table">
            <thead><tr><th>ID</th><th>Licencja</th><th>IP</th><th>Data</th><th>Akcje</th></tr></thead>
            <tbody>
            <?php while ($row = mysqli_fetch_assoc($res)): ?>
                <tr>
                    <td><?php echo (int)$row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['license_key']); ?></td>
                    <td><?php echo htmlspecialchars($row['ip']); ?></td>
                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                    <td>
                        <a class="link-del" href="delete.php?id=<?php echo (int)$row['id']; ?>" onclick="return confirm('Usuń tę licencję?')">Usuń</a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
