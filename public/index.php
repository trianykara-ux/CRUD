<?php
// File: PJ/public/index.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

require_once '../config/database.php';
require_once '../controller/UserController.php';

$db = (new Database())->getConnection();

// Contoh Routing: Jika URL yang diakses adalah /public/users
$request_uri = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
$resource = end($request_uri); 

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $resource === 'users') {
    $controller = new UserController($db);
    $controller->index();
} else {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Endpoint not found."]);
}
?>