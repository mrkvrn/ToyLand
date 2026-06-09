<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Деревянный конструктор - ToyLand</title>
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
        <img src="wood.png" alt="Деревянный конструктор">
        <div class="product-info">
            <h1>Деревянный конструктор</h1>
            <p class="price">2800 ₽</p>
            <p class="description">
                Экологичный и безопасный конструктор из натурального дерева! 
                Этот набор развивает творческое мышление, моторику и воображение. 
                Изготовлен из высококачественной древесины бука с безопасными 
                красителями на водной основе. Идеальный подарок для юных строителей.
            </p>
            <ul class="features">
                <li>Материал: натуральное дерево</li>
                <li>Возраст: от 4 лет</li>
                <li>Покрытие: безопасные красители на водной основе</li>
                <li>Размер упаковки: 30x25x10 см</li>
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