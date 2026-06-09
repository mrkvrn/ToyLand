<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация - ToyLand</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <ul>
        <li><a href="index.php">Главная</a></li>
        <li><a href="catalog.php">Каталог</a></li>
        <li><a href="login.php">Войти</a></li>
    </ul>
    <hr>
    <h1>Регистрация</h1>
    <?php if (isset($_GET['error'])): ?>
    <p class="error"><?= htmlspecialchars($_GET['error']) ?></p>
    <?php endif; ?>
    <form action="process_register.php" method="POST">
        <p>
            <label>Имя:</label><br>
            <input type="text" name="name" required>
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required>
        </p>
        <p>
            <label>Возраст (необязательно):</label><br>
            <input type="number" name="age" min="0" max="150">
        </p>
        <p>
            <label>Пароль:</label><br>
            <input type="password" name="password" required minlength="6">
        </p>
        <p>
            <button type="submit">Зарегистрироваться</button>
        </p>
    </form>
    <p style="text-align: center; margin-top: 20px;">
        Уже есть аккаунт? <a href="login.php">Войти</a>
    </p>
    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>
</body>
</html>