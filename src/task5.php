<?php
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {
    $login = preg_replace('/[^a-zA-Z0-9]/', '', $_POST['login']);
    $basePath = __DIR__ . '/' . $login;
    if (is_dir($basePath)) {
        $message = "<p style='color: red;'>Помилка: Користувач із таким логіном уже існує!</p>";
    } else {
        mkdir($basePath, 0777);
        $subDirs = ['video', 'music', 'photo'];
        foreach ($subDirs as $dir) {
            $path = $basePath . '/' . $dir;
            mkdir($path, 0777);
            file_put_contents($path . '/readme.txt', "Це папка $dir користувача $login");
        }
        $message = "<p style='color: green;'>Папку для <b>$login</b> та підпапки створено успішно!</p>";
    }
}
?>

<form method="post">
    Логін: <input type="text" name="login" required><br><br>
    Пароль: <input type="password" name="password" required><br><br>
    <button type="submit" name="create">Створити структуру</button>
</form>
<?= $message ?>
<br><a href="delete.php">Перейти до видалення</a>