<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Каталог - ToyLand</title>
    <link rel="stylesheet" href="style.css">
</head>
<body <?php if(isset($_SESSION['user_id'])): ?> data-user-id="<?= $_SESSION['user_id'] ?>" <?php endif; ?>>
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
    <h1>Каталог Игрушек</h1>
    
    <h3>Фильтр товаров</h3>
    <select id="categoryFilter">
        <option value="all">Все товары</option>
        <option value="soft">Мягкие игрушки</option>
        <option value="constructor">Конструкторы</option>
        <option value="cars">Машинки</option>
        <option value="dolls">Куклы</option>
    </select>
    
    <div class="product-card product" data-name="Плюшевый мишка" data-price="1500" data-category="soft">
        <a href="item1.php" class="product-image-link">
            <img src="bear.png" alt="Плюшевый мишка" width="250">
        </a>
        <h3>Плюшевый мишка</h3>
        <p>Цена: 1500 ₽</p>
        <p class="short-description">Мягкий и пушистый друг для вашего ребенка</p>
        <button class="add-to-cart">В корзину</button>
    </div>
    
    <div class="product-card" data-name="Деревянный конструктор" data-price="2800" data-category="constructor">
        <a href="item5.php" class="product-image-link">
            <img src="wood.png" alt="Деревянный конструктор" width="250">
        </a>
        <h3>Деревянный конструктор</h3>
        <p>Цена: 2800 ₽</p>
        <p class="short-description">Экологичный конструктор из натурального дерева</p>
        <button class="add-to-cart">В корзину</button>
    </div>

    <div class="product-card" data-name="Гоночная машинка" data-price="890" data-category="cars">
        <a href="item3.php" class="product-image-link">
            <img src="car.png" alt="Машинка" width="250">
        </a>
        <h3>Гоночная машинка</h3>
        <p>Цена: 890 ₽</p>
        <p class="short-description">Скоростная машинка с инерционным двигателем</p>
        <button class="add-to-cart">В корзину</button>
    </div>

    <div class="product-card" data-name="Заяц плюшевый" data-price="1100" data-category="soft">
        <a href="item6.php" class="product-image-link">
            <img src="rabbit.png" alt="Заяц" width="250">
        </a>
        <h3>Заяц плюшевый</h3>
        <p>Цена: 1100 ₽</p>
        <p class="short-description">Мягкий зайчик с длинными ушками</p>
        <button class="add-to-cart">В корзину</button>
    </div>

    <div class="product-card" data-name="Кукла Барби" data-price="1200" data-category="dolls">
        <a href="item4.php" class="product-image-link">
            <img src="barbie.png" alt="Барби" width="250">
        </a>
        <h3>Кукла Барби</h3>
        <p>Цена: 1200 ₽</p>
        <p class="short-description">Красивая кукла с аксессуарами</p>
        <button class="add-to-cart">В корзину</button>
    </div>
    
    <div class="product-card" data-name="LEGO Classic" data-price="3500" data-category="constructor">
        <a href="item2.php" class="product-image-link">
            <img src="lego.png" alt="LEGO" width="250">
        </a>
        <h3>LEGO Classic</h3>
        <p>Цена: 3500 ₽</p>
        <p class="short-description">Набор для строительства из 1000 деталей</p>
        <button class="add-to-cart">В корзину</button>
    </div>
    
    <hr>
    <h2>Корзина</h2>
    <ul id="cartItems"></ul>
    <p id="totalPrice">Итого: 0 ₽</p>
    <button id="clearCart">Очистить корзину</button>
    <button id="payButton">Оплатить</button>
    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>
    <script src="script.js?v=2"></script>
</body>
</html>