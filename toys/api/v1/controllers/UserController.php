<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    private $userModel;
    
    public function __construct() {
        $this->userModel = new User();
    }
    
    public function getAll() {
        $users = $this->userModel->getAll();
        $this->sendResponse(['status' => 'success', 'data' => $users]);
    }
    
    public function getById($id) {
        $user = $this->userModel->getById($id);
        if ($user) {
            $this->sendResponse(['status' => 'success', 'data' => $user]);
        } else {
            $this->sendError('Пользователь не найден', 404);
        }
    }
    
    public function create($data) {
        if (empty($data['name']) || empty($data['email'])) {
            $this->sendError('Заполните обязательные поля: name, email', 400);
        }
        
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $this->sendError('Неверный формат email', 400);
        }
        
        $result = $this->userModel->create(
            $data['name'],
            $data['email'],
            $data['age'] ?? null
        );
        
        if (isset($result['error'])) {
            $this->sendError($result['error'], 400);
        } else {
            $this->sendResponse([
                'status' => 'success',
                'message' => 'Пользователь создан',
                'data' => $result['user']
            ], 201);
        }
    }
    
    public function sendResponse($data, $statusCode = 200) {
        http_response_code($statusCode);
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }
    
    public function sendError($message, $statusCode = 400) {
        http_response_code($statusCode);
        echo json_encode(['status' => 'error', 'message' => $message], JSON_UNESCAPED_UNICODE);
        exit;
    }
}