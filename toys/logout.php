<?php
session_start();

function writeLog($login, $action) {
    $dir = __DIR__ . '/logs';
    $file = $dir . '/auth.log';
    if (!file_exists($dir)) {
        mkdir($dir, 0777, true);
    }
    $time = date('Y-m-d H:i:s');
    $ip = $_SERVER['REMOTE_ADDR'];
    $line = $time . " | ip=" . $ip . " | login=" . $login . " | action=" . $action;
    $line .= PHP_EOL;
    file_put_contents($file, $line, FILE_APPEND);
}

if (isset($_SESSION['user_login'])) {
    writeLog($_SESSION['user_login'], 'LOGOUT');
}

$_SESSION = array();
session_destroy();

header('Location: login.php');
exit;
?>