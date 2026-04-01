<?php
if (isset($_GET['size'])) {
    setcookie("size", $_GET['size'], time() + (86400 * 30), "/");
    header("Location: index.php");
    exit();
}
$fontSize = $_COOKIE['size'] ?? '16px';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <style>
        body { font-size: <?= htmlspecialchars($fontSize) ?>; }
    </style>
</head>
<body>
<a href="?size=72px">Великий</a>
<a href="?size=54px">Середній</a>
<a href="?size=24px">Маленький</a>
</body>
</html>
