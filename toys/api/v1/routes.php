<?php
function route($method, $uri, $controller, $input) {
    if (strpos($uri, '/index.php/') !== false) {
        $uri = substr($uri, strpos($uri, '/index.php/') + 11);
    } elseif (strpos($uri, '/api/v1/') !== false) {
        $uri = substr($uri, strpos($uri, '/api/v1/') + 8);
    }
    
    $parts = explode('/', trim($uri, '/'));
    $endpoint = $parts[0] ?? '';
    $id = $parts[1] ?? null;
    
    switch ($method) {
        case 'GET':
            if ($endpoint === 'users') {
                if ($id !== null && is_numeric($id)) {
                    $controller->getById($id);
                } else {
                    $controller->getAll();
                }
            } else {
                $controller->sendError('Endpoint not found', 404);
            }
            break;
            
        case 'POST':
            if ($endpoint === 'users') {
                $controller->create($input);
            } else {
                $controller->sendError('Endpoint not found', 404);
            }
            break;
            
        default:
            $controller->sendError('Method not allowed', 405);
    }
}