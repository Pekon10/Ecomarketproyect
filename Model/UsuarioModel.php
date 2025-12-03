<?php
require_once __DIR__ . '/Conexion.php';
class UsuarioModel {
    private $db;
    public function __construct(){ $this->db = (new Conexion())->getConnection(); }

    public function getByUsername($usuario) {
        $stmt = $this->db->prepare("SELECT * FROM usuarios WHERE usuario = ?");
        $stmt->bind_param("s",$usuario); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getAll() {
        $res = $this->db->query("SELECT * FROM usuarios ORDER BY id_usuario DESC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function create($nombre,$usuario,$password,$rol){
        $stmt = $this->db->prepare("INSERT INTO usuarios (nombre,usuario,password,rol) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$nombre,$usuario,$password,$rol);
        return $stmt->execute();
    }
}
