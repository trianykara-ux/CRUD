<?php
// Set Header
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Handle preflight request (OPTIONS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Setup
require_once '../config/database.php';
require_once '../controller/UserController.php';

$db = (new Database())->getConnection();
$controller = new UserController($db);

// Mendapatkan method dan path URI
$request_method = $_SERVER['REQUEST_METHOD'];
// Logika untuk mendapatkan resource dan ID dari path. Contoh path: /PJ/CRUD/public/users/1
$request_uri = explode('/', trim($_SERVER['REQUEST_URI'], '/')); 
$public_pos = array_search('public', $request_uri);
$resource = isset($request_uri[$public_pos + 1]) ? $request_uri[$public_pos + 1] : '';
$id = isset($request_uri[$public_pos + 2]) ? $request_uri[$public_pos + 2] : null;

// Routing Logika CRUD
if ($resource === 'users') {
    if ($request_method === 'GET') {
        if ($id) {
            $controller->show($id); // GET /users/{id}
        } else {
            $controller->index();  // GET /users
        }
    } elseif ($request_method === 'POST') {
        $controller->create();     // POST /users
    } elseif ($request_method === 'PUT') {
        if ($id) {
            $controller->update($id); // PUT /users/{id}
        } else {
            http_response_code(400); 
            echo json_encode(["success" => false, "message" => "ID diperlukan untuk PUT."]);
        }
    } elseif ($request_method === 'DELETE') {
        if ($id) {
            $controller->delete($id); // DELETE /users/{id}
        } else {
            http_response_code(400); 
            echo json_encode(["success" => false, "message" => "ID diperlukan untuk DELETE."]);
        }
    } else {
        http_response_code(405); 
        echo json_encode(["success" => false, "message" => "Method tidak diizinkan."]);
    }
} else {
    http_response_code(404);
    echo json_encode(["success" => false, "message" => "Endpoint not found."]);
}
?>