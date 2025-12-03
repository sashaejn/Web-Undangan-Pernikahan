<?php
class Database {

    private $host = "localhost";
    private $db_name = "db_weddingweb";
    private $username = "root";
    private $password = "";
    private $conn;

    public function getConnection() {

        if ($this->conn) return $this->conn;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );

        } catch (PDOException $exception) {

            header("Content-Type: application/json");
            echo json_encode([
                "status" => "error",
                "message" => "Koneksi database gagal."
            ]);
            exit;
        }

        return $this->conn;
    }
}
?>
