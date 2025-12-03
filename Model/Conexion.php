<?php
class Conexion {
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $db = "bd_ecomarket";
    private $con;

    public function __construct() {
        $this->con = new mysqli($this->host, $this->user, $this->pass, $this->db);
        if ($this->con->connect_error) {
            die("Conexión fallida: " . $this->con->connect_error);
        }
        $this->con->set_charset("utf8mb4");
    }

    public function getConnection() { return $this->con; }
}
