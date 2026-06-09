<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>LEGO Classic - ToyLand</title>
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
        <img src="lego.png" alt="LEGO Classic">
        <div class="product-info">
            <h1>LEGO Classic</h1>
            <p class="price">3500 ₽</p>
            <p class="description">
                Набор для строительства из 1000 деталей! Развивает творческое мышление, 
                мелкую моторику и воображение. Идеальный подарок для юных инженеров и архитекторов.
            </p>
            <ul class="features">
                <li>Количество деталей: 1000</li>
                <li>Материал: ABS-пластик</li>
                <li>Возраст: от 6 лет</li>
                <li>Тема: классический набор</li>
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