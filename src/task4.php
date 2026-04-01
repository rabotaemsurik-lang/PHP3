<?php
$uploadDir = __DIR__ . '/uploads/';

if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
$message = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['image'])) {
    $file = $_FILES['image'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $fileName = basename($file['name']);
        $targetPath = $uploadDir . $fileName;
        $check = getimagesize($file['tmp_name']);
        if ($check !== false) {
            if (move_uploaded_file($file['tmp_name'], $targetPath)) {
                $message = "<p style='color: green;'>Файл $fileName успішно завантажено!</p>";
            } else {
                $message = "<p style='color: red;'>Помилка при збереженні файлу.</p>";
            }
        } else {
            $message = "<p style='color: red;'>Файл не є зображенням.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Помилка завантаження: " . $file['error'] . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Завантаження зображень</title>
</head>
<body>

<h1>Завантаження зображень на сервер</h1>

<?= $message ?>

<form action="task4.php" method="post" enctype="multipart/form-data">
    <label for="fileSelect">Виберіть файл (jpg, png, gif):</label><br><br>
    <input type="file" name="image" id="fileSelect" accept="image/*" required>
    <br><br>
    <button type="submit">Завантажити на сервер</button>
</form>

<hr>
<h2>Завантажені зображення:</h2>
<div style="display: flex; gap: 10px; flex-wrap: wrap;">
    <?php
    $images = array_diff(scandir($uploadDir), ['.', '..']);
    foreach ($images as $img): ?>
        <div style="text-align: center;">
            <img src="uploads/<?= $img ?>" width="150" style="border: 1px solid lightgrey;"><br>
            <span><?= $img ?></span>
        </div>
    <?php endforeach; ?>
</div>
</body>
</html>