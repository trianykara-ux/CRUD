<?php
// File: PJ/controller/UserController.php
require_once '../model/User.php';

class UserController {
    private $user;

    public function __construct($db){ $this->user = new User($db); }

    public function index() {
        $stmt = $this->user->readAll();
        $users_arr = ["success" => true, "data" => []];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            array_push($users_arr["data"], $row);
        }
        
        http_response_code(200);
        echo json_encode($users_arr);
    }
}
?>