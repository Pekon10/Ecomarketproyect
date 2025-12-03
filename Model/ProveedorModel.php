<?php
require_once __DIR__ . '/Conexion.php';
class ProveedorModel {
    private $db;
    public function __construct(){ $this->db = (new Conexion())->getConnection(); }

    public function getAll(){
        $res = $this->db->query("SELECT * FROM proveedores ORDER BY id_proveedor DESC");
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM proveedores WHERE id_proveedor=?");
        $stmt->bind_param("i",$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nombre,$ruc,$telefono,$direccion){
        $stmt = $this->db->prepare("INSERT INTO proveedores (nombre,ruc,telefono,direccion) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss",$nombre,$ruc,$telefono,$direccion); return $stmt->execute();
    }

    public function update($id,$nombre,$ruc,$telefono,$direccion){
        $stmt = $this->db->prepare("UPDATE proveedores SET nombre=?, ruc=?, telefono=?, direccion=? WHERE id_proveedor=?");
        $stmt->bind_param("ssssi",$nombre,$ruc,$telefono,$direccion,$id); return $stmt->execute();
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM proveedores WHERE id_proveedor=?");
        $stmt->bind_param("i",$id); return $stmt->execute();
    }
}
