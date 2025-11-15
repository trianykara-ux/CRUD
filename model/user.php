<?php
// File: PJ/model/User.php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db){ $this->conn = $db; }

    public function readAll(){
        $query = "SELECT id, name, email FROM " . $this->table_name . " ORDER BY id ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
}
?>