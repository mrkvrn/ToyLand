<?php
class User {
    // Данные хранятся в памяти (статический массив)
    private static $users = null;
    
    private function init() {
        if (self::$users === null) {
            // Начальные пользователи (появляются при каждом запуске)
            self::$users = [
                [
                    'id' => 1,
                    'name' => 'Админ',
                    'email' => 'admin@toyland.com',
                    'age' => 30
                ],
                [
                    'id' => 2,
                    'name' => 'Пользователь',
                    'email' => 'user@toyland.com',
                    'age' => 25
                ]
            ];
        }
    }
    
    public function getAll() {
        $this->init();
        return self::$users;
    }
    
    public function getById($id) {
        $this->init();
        foreach (self::$users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        return null;
    }
    
    public function create($name, $email, $age = null) {
        $this->init();
        
        // Проверка уникальности email
        foreach (self::$users as $user) {
            if (strtolower($user['email']) === strtolower($email)) {
                return ['error' => 'Email уже существует'];
            }
        }
        
        // Валидация возраста
        if ($age !== null && $age !== '') {
            if (!is_numeric($age) || $age < 0 || $age > 150) {
                return ['error' => 'Возраст должен быть числом от 0 до 150'];
            }
            $age = (int)$age;
        } else {
            $age = null;
        }
        
        $newId = empty(self::$users) ? 1 : max(array_column(self::$users, 'id')) + 1;
        
        $newUser = [
            'id'    => $newId,
            'name'  => $name,
            'email' => $email,
            'age'   => $age
        ];
        
        self::$users[] = $newUser;
        
        return ['success' => true, 'user' => $newUser];
    }
}