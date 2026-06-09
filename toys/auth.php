<?php
session_start();
require_once 'users.php';

function writeLog($login, $action) {
    $dir = __DIR__ . '/logs';
    if (!file_exists($dir)) mkdir($dir, 0777, true);
    $time = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    file_put_contents(
        $dir . '/auth.log',
        "$time | ip=$ip | login=$login | action=$action" . PHP_EOL,
        FILE_APPEND
    );
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$login = trim($_POST['login'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($login) || empty($password)) {
    header('Location: login.php?error=Заполните+все+поля');
    exit;
}

// Ищем пользователя по email
$user = $users[$login] ?? null;

if (!$user) {
    writeLog($login, 'FAIL_LOGIN_USER_NOT_EXISTS');
    header('Location: login.php?error=login_failed');
    exit;
}

if (password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_login'] = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    writeLog($login, 'SUCCESS_LOGIN');
    header('Location: index.php');
    exit;
} else {
    writeLog($login, 'FAIL_LOGIN_WRONG_PASSWORD');
    header('Location: login.php?error=login_failed');
    exit;
}