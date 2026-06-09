<?php
session_start();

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
    header('Location: register.php');
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$age = !empty($_POST['age']) ? (int)$_POST['age'] : null;

if (empty($name) || empty($email) || empty($password)) {
    header('Location: register.php?error=Заполните+все+поля');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: register.php?error=Неверный+формат+email');
    exit;
}
if (strlen($password) < 6) {
    header('Location: register.php?error=Пароль+минимум+6+символов');
    exit;
}

$registeredUsers = [];
if (file_exists(__DIR__ . '/registered_users.php')) {
    require_once __DIR__ . '/registered_users.php';
}

if (isset($registeredUsers[$email])) {
    writeLog($email, 'FAIL_REGISTER_EMAIL_EXISTS');
    header('Location: register.php?error=Email+уже+занят');
    exit;
}

$newUserId = empty($registeredUsers) ? 1 : max(array_column($registeredUsers, 'id')) + 1;
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$registeredUsers[$email] = [
    'id' => $newUserId,
    'name' => $name,
    'email' => $email,
    'age' => $age,
    'password_hash' => $passwordHash
];

$content = "<?php\n\$registeredUsers = " . var_export($registeredUsers, true) . ";\n?>";
file_put_contents(__DIR__ . '/registered_users.php', $content);

$apiFile = __DIR__ . '/data/api_users.json';
$apiDir = dirname($apiFile);
if (!file_exists($apiDir)) {
    mkdir($apiDir, 0777, true);
}

$apiUsers = [];
if (file_exists($apiFile)) {
    $apiUsers = json_decode(file_get_contents($apiFile), true) ?? [];
}

$emailExistsInApi = false;
foreach ($apiUsers as $apiUser) {
    if (strtolower($apiUser['email']) === strtolower($email)) {
        $emailExistsInApi = true;
        break;
    }
}

if (!$emailExistsInApi) {
    $apiUsers[] = [
        'id' => $newUserId,
        'name' => $name,
        'email' => $email,
        'age' => $age
    ];
    
    file_put_contents(
        $apiFile, 
        json_encode($apiUsers, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
}

$_SESSION['user_id'] = $newUserId;
$_SESSION['user_login'] = $name;
$_SESSION['user_email'] = $email;

writeLog($email, 'SUCCESS_REGISTER_AND_LOGIN');
header('Location: index.php');
exit;