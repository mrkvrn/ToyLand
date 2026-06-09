<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Кукла Барби - ToyLand</title>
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
        <img src="barbie.png" alt="Кукла Барби">
        <div class="product-info">
            <h1>Кукла Барби</h1>
            <p class="price">1200 ₽</p>
            <p class="description">
                Красивая кукла с аксессуарами! В комплекте платье, туфельки и сумочка. 
                Подвижные суставы позволяют принимать различные позы. Отличный подарок 
                для маленькой принцессы.
            </p>
            <ul class="features">
                <li>Высота: 29 см</li>
                <li>Материал: винил, пластик</li>
                <li>Возраст: от 3 лет</li>
                <li>Комплект: кукла + аксессуары</li>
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