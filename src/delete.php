<?php
function removeDirectory($path) {
    if (is_dir($path)) {
        $files = array_diff(scandir($path), ['.', '..']);
        foreach ($files as $file) {
            $currentPath = $path . '/' . $file;
            is_dir($currentPath) ? removeDirectory($currentPath) : unlink($currentPath);
        }
        return rmdir($path);
    }
    return false;
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $login = preg_replace('/[^a-zA-Z0-9]/', '', $_POST['login']);
    $basePath = __DIR__ . '/' . $login;

    if (is_dir($basePath)) {
        if (removeDirectory($basePath)) {
            $message = "<p style='color: green;'>Папку користувача $login видалено!</p>";
        } else {
            $message = "<p style='color: red;'>Не вдалося видалити папку.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Папки з таким логіном не знайдено!</p>";
    }
}
?>
<h2>Видалення каталогу</h2>
<form method="post">
    Логін: <input type="text" name="login" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    <button type="submit" name="delete">Видалити все</button>
</form>
<?= $message ?>
<br><a href="task5.php">Назад до створення</a>