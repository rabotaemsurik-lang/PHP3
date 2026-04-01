<?php
session_start();
$formsPath = __DIR__ . '/forTask2/';
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: task2.php");
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['form']) && $_POST['form'] === 'login') {
    $login = $_POST['login'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($login === 'Admin' && $password === 'password') {
        $_SESSION['user'] = $login;
        unset($_SESSION['error']);
    } else {
        $_SESSION['error'] = 'Невірний логін або пароль!';
    }
    header("Location: task2.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title></title>
</head>
<body>

<?php
if (isset($_SESSION['user'])) {
    include $formsPath . 'form-logged.php';
} else {
    include $formsPath . 'form-login.php';
}
?>

</body>
</html>