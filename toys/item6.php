<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Заяц плюшевый - ToyLand</title>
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
        <img src="rabbit.png" alt="Заяц плюшевый">
        <div class="product-info">
            <h1>Заяц плюшевый</h1>
            <p class="price">1100 ₽</p>
            <p class="description">
                Нежный и мягкий плюшевый зайчик с длинными ушками! 
                Этот очаровательный зверёк станет лучшим другом вашего ребёнка. 
                Изготовлен из гипоаллергенного плюша высшего качества, 
                безопасен даже для самых маленьких. Легко стирается и сохраняет форму.
            </p>
            <ul class="features">
                <li>Материал: гипоаллергенный плюш, синтепух</li>
                <li>Размер: 35 см</li>
                <li>Возраст: от 0 лет</li>
                <li>Цвет: розовый</li>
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