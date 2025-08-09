<?php
class Database
{
    private $host = 'localhost';
    private $db_name = 'cyberpunk_portfolio';
    private $username = 'root';
    private $password = '';
    private $conn;

    public function connect()
    {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
                ]
            );
        } catch (PDOException $e) {
            echo "Connection Error: " . $e->getMessage();
            return null;
        }

        return $this->conn;
    }

    // Add this method to allow access to the PDO connection
    public function getConnection()
    {
        // If not connected, connect first
        if ($this->conn === null) {
            $this->connect();
        }
        return $this->conn;
    }
}
