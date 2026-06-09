<?php

$users = [
    'admin@toyland.com' => [
        'id' => 1,
        'name' => 'Админ',
        'email' => 'admin@toyland.com',
        'age' => 30,
        'password_hash' => password_hash('admin123', PASSWORD_DEFAULT)
    ],
    'user@toyland.com' => [
        'id' => 2,
        'name' => 'Пользователь',
        'email' => 'user@toyland.com',
        'age' => 25,
        'password_hash' => password_hash('user123', PASSWORD_DEFAULT)
    ]
];


if (file_exists(__DIR__ . '/registered_users.php')) {
    require_once __DIR__ . '/registered_users.php';
    if (isset($registeredUsers) && is_array($registeredUsers)) {
        $users = array_merge($users, $registeredUsers);
    }
}