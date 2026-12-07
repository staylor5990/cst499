<?php
require_once __DIR__ . "/errors.php";

class Database {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $name = "cst499_db";
    private $conn;

    public function __construct() {
        // Report database problems as exceptions so they can be logged and handled
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->name);
        $this->conn->set_charset("utf8mb4");
    }

    public function getConnection() { return $this->conn; }

    public function close() { $this->conn->close(); }
}
?>