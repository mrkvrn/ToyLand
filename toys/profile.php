<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once 'users.php';
$currentUser = null;
foreach ($users as $login => $user) {
    if ($user['id'] == $_SESSION['user_id']) {
        $currentUser = $user;
        $currentUser['login'] = $login;
        break;
    }
}

if (!$currentUser) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Профиль - ToyLand</title>
    <link rel="stylesheet" href="style.css">
</head>
<body data-user-id="<?= $_SESSION['user_id'] ?>">
    <ul>
        <li><a href="index.php">Главная</a></li>
        <li><a href="catalog.php">Каталог</a></li>
        <li><a href="profile.php">Профиль</a></li>
        <li><a href="logout.php">Выйти (<?= $_SESSION['user_login'] ?>)</a></li>
    </ul>
    <hr>

    <div class="profile-container">
        <h1>Мой профиль</h1>

        <div class="profile-card">
            <div class="avatar-section">
                <div class="avatar-wrapper">
                    <img src="avatars/default.png" alt="Аватар" class="avatar-image" id="avatarImage">
                </div>
                <input type="file" accept="image/*" id="avatarInput" style="display:none">
                <button onclick="document.getElementById('avatarInput').click()" class="upload-btn">Загрузить фото</button>
            </div>

            <div class="user-info">
                <h2>Информация</h2>
                <div class="info-item">
                    <span class="label">Ник:</span>
                    <span class="value"><?= htmlspecialchars($currentUser['name'] ?? $currentUser['login']) ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Email:</span>
                    <span class="value"><?= htmlspecialchars($currentUser['login']) ?></span>
                </div>
                <div class="info-item">
                    <span class="label">Возраст:</span>
                    <span class="value"><?= isset($currentUser['age']) ? $currentUser['age'] . ' лет' : 'Не указан' ?></span>
                </div>
            </div>
        </div>

        <div class="profile-card" style="flex-direction: column;">
            <h2>История покупок</h2>
            <div id="ordersList">
                <p style="color: #7fff00;">Загрузка заказов...</p>
            </div>
        </div>
    </div>

    <hr>
    <footer>
        <p>©2026 ToyLand. Все права защищены</p>
    </footer>

    <script>
        // Аватар
        const userId = document.body.dataset.userId;
        const avatarKey = 'avatar_user_' + userId;
        const savedAvatar = localStorage.getItem(avatarKey);
        if (savedAvatar) {
            document.getElementById('avatarImage').src = savedAvatar;
        }
        document.getElementById('avatarInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    document.getElementById('avatarImage').src = event.target.result;
                    localStorage.setItem(avatarKey, event.target.result);
                };
                reader.readAsDataURL(file);
            }
        });

        // История заказов
        const ordersKey = userId ? 'orders_user_' + userId : 'orders_guest';
        const orders = JSON.parse(localStorage.getItem(ordersKey) || '[]');
        const ordersList = document.getElementById('ordersList');

        if (orders.length === 0) {
            ordersList.innerHTML = '<p style="color: #e0e0e0; text-align: center;">У вас пока нет покупок. Добавьте товары в корзину на странице каталога и оформите заказ.</p>';
        } else {
            let html = '';
            [...orders].reverse().forEach(order => {
                html += '<div class="order-card">';
                html += '<h3>Заказ №' + order.id + '</h3>';
                html += '<p class="order-date">' + order.date + '</p>';
                html += '<ul class="order-items">';
                order.items.forEach(item => {
                    html += '<li>' + item.name + ' — <strong>' + item.price + ' ₽</strong></li>';
                });
                html += '</ul>';
                html += '<p class="order-total">Итого: <strong>' + order.total + ' ₽</strong></p>';
                html += '</div>';
            });
            ordersList.innerHTML = html;
        }
    </script>
</body>
</html>