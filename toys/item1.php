<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Плюшевый мишка - ToyLand</title>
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
    <div class="product-detail">
        <img src="bear.png" alt="Плюшевый мишка">
        <div class="product-info">
            <h1>Плюшевый мишка</h1>
            <p class="price">1500 ₽</p>
            <p class="description">
                Мягкий и пушистый друг для вашего ребенка! Этот звёздный плюшевый мишка 
                станет лучшим компаньоном для игр и сна. Изготовлен из гипоаллергенных 
                материалов, безопасен для детей от 3 лет.
            </p>
            <ul class="features">
                <li>Материал: плюш, синтепон</li>
                <li>Размер: 30 см</li>
                <li>Возраст: от 3 лет</li>
                <li>Цвет: синий</li>
            </ul>
            <a href="catalog.php" class="back-link">← Вернуться в каталог</a>
        </div>
    </div>
    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>
    <script src="script.js"></script>
</body>
</html>