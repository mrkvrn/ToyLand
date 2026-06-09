<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Гоночная машинка - ToyLand</title>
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
        <img src="car.png" alt="Гоночная машинка">
        <div class="product-info">
            <h1>Гоночная машинка</h1>
            <p class="price">890 ₽</p>
            <p class="description">
                Скоростная машинка с инерционным двигателем! Яркий дизайн и реалистичные 
                детали делают её любимой игрушкой каждого ребёнка. Отлично развивает 
                координацию движений.
            </p>
            <ul class="features">
                <li>Тип двигателя: инерционный</li>
                <li>Материал: пластик, металл</li>
                <li>Возраст: от 3 лет</li>
                <li>Масштаб: 1:24</li>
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