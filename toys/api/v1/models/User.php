<?php
class User {
    private $file;
    
    public function __construct() {
        $this->file = __DIR__ . '/../../../data/api_users.json';
        $dir = dirname($this->file);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
    }
    
    private function loadUsers() {
        clearstatcache(true, $this->file);
        $data = file_get_contents($this->file);
        return json_decode($data, true) ?? [];
    }
    
    private function saveUsers($users) {
        file_put_contents(
            $this->file, 
            json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );
    }
    
    public function getAll() {
        return $this->loadUsers();
    }
    
    public function getById($id) {
        $users = $this->loadUsers();
        foreach ($users as $user) {
            if ($user['id'] == $id) {
                return $user;
            }
        }
        return null;
    }
    
    public function create($name, $email, $age = null) {
        $users = $this->loadUsers();
        
        // Проверка уникальности email
        foreach ($users as $user) {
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
        
        $newId = empty($users) ? 1 : max(array_column($users, 'id')) + 1;
        
        $newUser = [
            'id'    => $newId,
            'name'  => $name,
            'email' => $email,
            'age'   => $age
        ];
        
        $users[] = $newUser;
        $this->saveUsers($users);
        
        return ['success' => true, 'user' => $newUser];
    }
}