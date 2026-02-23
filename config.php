<?php
class Database {
    private $host = '127.0.0.1';
    private $user = 'john';
    private $pass = '123456';
    private $dbname = 'database';
    private $port = 3307;

    public $conn;

    public function __construct() {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname,
            $this->port
        );

        if ($this->conn->connect_error) {
            die('Connection Failed: ' . $this->conn->connect_error);
        }
    }
}

$db = new Database();
echo "CONNECTED!";
?>