<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Магазин Игрушек "ToyLand"</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <ul>
        <li><a href="index.php">Главная</a></li>
        <li><a href="catalog.php">Каталог</a></li>
        <li><a href="profile.php">Профиль</a></li>
        <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Выйти (<?php echo $_SESSION['user_login']; ?>)</a></li>
        <?php else: ?>
        <li><a href="login.php">Войти</a></li>
        <?php endif; ?>

    </ul>
    <hr>
    <h1>Магазин Игрушек "ToyLand"</h1>
    <p>Добро пожаловать в наш магазин лучших игрушек для детей!</p>
    <p>У нас вы найдете: плюшевых мишек, конструкторы, машинки, куклы и многое другое!</p>
    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>
</body>
</html>