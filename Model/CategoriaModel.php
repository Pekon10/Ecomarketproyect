<?php
require_once __DIR__ . '/Conexion.php';
class CategoriaModel {
    private $db;
    public function __construct(){ $this->db = (new Conexion())->getConnection(); }

    public function getAll(){
        $res = $this->db->query("SELECT * FROM categorias ORDER BY id_categoria DESC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM categorias WHERE id_categoria=?");
        $stmt->bind_param("i",$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nombre,$descripcion){
        $stmt = $this->db->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?,?)");
        $stmt->bind_param("ss",$nombre,$descripcion); return $stmt->execute();
    }

    public function update($id,$nombre,$descripcion){
        $stmt = $this->db->prepare("UPDATE categorias SET nombre=?, descripcion=? WHERE id_categoria=?");
        $stmt->bind_param("ssi",$nombre,$descripcion,$id); return $stmt->execute();
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM categorias WHERE id_categoria=?");
        $stmt->bind_param("i",$id); return $stmt->execute();
    }
}
