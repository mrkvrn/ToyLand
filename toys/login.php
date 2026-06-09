<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - ToyLand</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <ul>
        <li><a href="index.php">Главная</a></li>
        <li><a href="catalog.php">Каталог</a></li>
    </ul>
    <hr>
    <h1>Авторизация</h1>
    <?php if (isset($_GET['error'])): ?>
    <p style="color: red;">Неверный логин или пароль</p>
    <?php endif; ?>
    <form action="auth.php" method="POST">
        <p>
            <label>Почта:</label><br>
            <input type="text" name="login" required>
        </p>
        <p>
            <label>Пароль:</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <button type="submit">Войти</button>
        </p>
    </form>
    <p style="text-align: center; margin-top: 20px;">
    Нет аккаунта? <a href="register.php">Зарегистрироваться</a>
    </p>
    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>
</body>
</html>