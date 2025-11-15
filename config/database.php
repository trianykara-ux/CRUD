<?php
// File: PJ/config/database.php
class Database {
    private $host = "localhost";
    private $db_name = "db_api_project"; 
    private $username = "root";        
    private $password = "";          
    public $conn;

    public function getConnection(){
        $this->conn = null;
        try {
            $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name;
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception){
            die("Connection error: " . $exception->getMessage());
        }
        return $this->conn;
    }
}
?>