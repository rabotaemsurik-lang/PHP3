<?php
$dir = __DIR__ . '/files/';
if (!is_dir($dir)) mkdir($dir);
$commentsFile = $dir . 'comments.txt';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_comment'])) {
    $name = strip_tags($_POST['name']);
    $text = strip_tags($_POST['text']);
    file_put_contents($commentsFile, "$name|$text" . PHP_EOL, FILE_APPEND);
    header("Location: task3.php");
    exit;
}
if (isset($_POST['process_files'])) {
    file_put_contents($dir . 'file1.txt', "футбол теніс шахмати теніс шахмати футбол футбол ");
    file_put_contents($dir . 'file2.txt', "футбол шахмати теніс волейбол шахмати шахмати футбол");

    $f1 = explode(" ", trim(file_get_contents($dir . 'file1.txt')));
    $f2 = explode(" ", trim(file_get_contents($dir . 'file2.txt')));
    file_put_contents($dir . 'only_f1.txt', implode(" ", array_diff($f1, $f2)));
    file_put_contents($dir . 'both.txt', implode(" ", array_unique(array_intersect($f1, $f2))));
    $counts1 = array_count_values($f1);
    $counts2 = array_count_values($f2);
    $more2 = [];
    foreach ($counts1 as $word => $count) {
        if ($count > 2 && ($counts2[$word] ?? 0) > 2) $more2[] = $word;
    }
    file_put_contents($dir . 'more2.txt', implode(" ", $more2));
}
if (isset($_POST['delete_file'])) {
    $target = $dir . $_POST['filename'];
    if (file_exists($target)) unlink($target);
}

if (isset($_POST['sort_words'])) {
    $sortFile = $dir . 'words_to_sort.txt';
    if (file_exists($sortFile)) {
        $words = explode(" ", trim(file_get_contents($sortFile)));
        sort($words, SORT_STRING | SORT_FLAG_CASE);
        file_put_contents($sortFile, implode(" ", $words));
    }
}
?>

<!DOCTYPE html>
<html lang="uk">
<head><meta charset="UTF-8"><title>Завдання 3</title></head>
<body>

<h3>1. Коментарі</h3>
<form method="post">
    <input type="text" name="name" placeholder="Ім'я" required>
    <input type="text" name="text" placeholder="Коментар" required>
    <button type="submit" name="add_comment">Додати</button>
</form>
<table >
    <?php
    if (file_exists($commentsFile)) {
        $lines = file($commentsFile);
        foreach ($lines as $line) {
            list($n, $t) = explode('|', trim($line));
            echo "<tr><td><b>$n</b></td><td>$t</td></tr>";
        }
    }
    ?>
</table>

<hr>
<h3>2. Робота з файлами слів</h3>
<form method="post">
    <button type="submit" name="process_files">Згенерувати 3 файли</button>
</form>
<form method="post" style="margin-top:10px;">
    <input type="text" name="filename" placeholder="Назва файлу (напр. both.txt)">
    <button type="submit" name="delete_file">Видалити файл</button>
</form>

<hr>
<h3>3. Сортування</h3>
<p>Створіть файл <i>files/words_to_sort.txt</i> зі словами через пробіл.</p>
<form method="post">
    <button type="submit" name="sort_words">Відсортувати за алфавітом</button>
</form>

</body>
</html>