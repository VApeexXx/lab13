<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");

$dataFile = 'users.json';

if (file_exists($dataFile)) {
    $users = json_decode(file_get_contents($dataFile), true);
} else {
    $users = [
        ["id" => 1, "name" => "Иван Петров", "email" => "ivan@example.com"],
        ["id" => 2, "name" => "Анна Смирнова", "email" => "anna@example.com"],
        ["id" => 3, "name" => "Павел Иванов", "email" => "pavel@example.com"],
        ["id" => 4, "name" => "Мария Козлова", "email" => "maria@example.com"]
    ];
}

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        echo json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
        
    case 'POST':
        $input = file_get_contents("php://input");
        $data = json_decode($input, true);
        
        if (!$data || !isset($data['name']) || !isset($data['email'])) {
            http_response_code(400);
            echo json_encode([
                "status" => "error",
                "message" => "Неверные данные. Требуются поля: name и email"
            ], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $name = trim($data['name']);
        $email = trim($data['email']);
        
        if (empty($name) || empty($email)) {
            echo json_encode([
                "status" => "error",
                "message" => "Имя и email не могут быть пустыми"
            ], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode([
                "status" => "error",
                "message" => "Некорректный формат email"
            ], JSON_UNESCAPED_UNICODE);
            break;
        }
        
        $newUser = [
            "id" => count($users) + 1,
            "name" => $name,
            "email" => $email
        ];
        
        $users[] = $newUser;
        
        file_put_contents($dataFile, json_encode($users, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
        
        echo json_encode([
            "status" => "success",
            "message" => "Данные успешно добавлены",
            "user" => $newUser
        ], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        break;
        
    default:
        http_response_code(405);
        echo json_encode([
            "status" => "error",
            "message" => "Метод не поддерживается"
        ], JSON_UNESCAPED_UNICODE);
        break;
}
?>