<?php
// Path relatif dari controller/ ke model/
require_once '../model/User.php'; 

class UserController {
    private $user;
    
    public function __construct($db){ 
        $this->user = new User($db); 
    }

    // POST: CREATE
    public function create() {
        // Ambil data JSON dari body request
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->username) || empty($data->email) || empty($data->password)) {
            http_response_code(400); // Bad Request
            echo json_encode(["success" => false, "message" => "Data tidak lengkap. Username, email, dan password wajib diisi."]);
            return;
        }

        $this->user->username = $data->username;
        $this->user->email = $data->email;
        $this->user->password = $data->password;

        if($this->user->create()){
            http_response_code(201); // Created
            echo json_encode(["success" => true, "message" => "User berhasil dibuat."]);
        } else {
            http_response_code(503); // Service Unavailable (masalah database)
            echo json_encode(["success" => false, "message" => "Gagal membuat user. (Mungkin username atau email sudah ada)."]);
        }
    }

    // GET: READ ALL
    public function index() {
        $stmt = $this->user->readAll();
        $users_arr = ["success" => true, "data" => []];
        
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)){
            array_push($users_arr["data"], $row);
        }

        http_response_code(200);
        echo json_encode($users_arr);
    }

    // GET: READ ONE
    public function show($id) {
        $this->user->id = $id;
        
        if($this->user->readOne()){
            http_response_code(200);
            $user_item = [
                "id" => $this->user->id, 
                "username" => $this->user->username, 
                "email" => $this->user->email
            ];
            echo json_encode(["success" => true, "data" => $user_item]);
        } else {
            http_response_code(404); // Not Found
            echo json_encode(["success" => false, "message" => "User tidak ditemukan."]);
        }
    }

    // PUT: UPDATE
    public function update($id) {
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->username) || empty($data->email)) {
            http_response_code(400);
            echo json_encode(["success" => false, "message" => "Data update tidak lengkap. Username dan email wajib diisi."]);
            return;
        }

        $this->user->id = $id;
        $this->user->username = $data->username;
        $this->user->email = $data->email;

        if($this->user->update()){
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "User berhasil diupdate."]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Gagal update user. (Mungkin ID tidak valid)."]);
        }
    }

    // DELETE: DELETE
    public function delete($id) {
        $this->user->id = $id;
        
        if($this->user->delete()){
            http_response_code(200);
            echo json_encode(["success" => true, "message" => "User berhasil dihapus."]);
        } else {
            http_response_code(503);
            echo json_encode(["success" => false, "message" => "Gagal menghapus user. (Mungkin ID tidak valid)."]);
        }
    }
}
?>