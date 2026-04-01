<h2>Авторизація</h2>

<?php if (isset($_SESSION['error'])): ?>
    <p style="color: red;"><?= $_SESSION['error'] ?></p>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<form action="" method="post">
    <input type="hidden" name="form" value="login">
    <div>
        <label>Логін:</label><br>
        <input type="text" name="login" required>
    </div>
    <br>
    <div>
        <label>Пароль:</label><br>
        <input type="password" name="password" required>
    </div>
    <br>
    <button type="submit">Увійти</button>
</form>