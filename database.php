<?php
class Database {
    private $host = "localhost";
    private $db_name = "internship_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function __construct() {
        $this->conn = new mysqli($this->host, $this->username, $this->password, $this->db_name);

        if ($this->conn->connect_error) {
            die(json_encode(["status" => "error", "message" => "Database Connection Failed: " . $this->conn->connect_error]));
        }
    }
}
?>