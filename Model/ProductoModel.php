<?php
require_once __DIR__ . '/Conexion.php';
class ProductoModel {
    private $db;
    public function __construct(){ $this->db = (new Conexion())->getConnection(); }

    public function getAll(){
        $sql = "SELECT p.*, c.nombre AS categoria, pr.nombre AS proveedor
                FROM productos p
                LEFT JOIN categorias c ON p.id_categoria=c.id_categoria
                LEFT JOIN proveedores pr ON p.id_proveedor=pr.id_proveedor
                ORDER BY p.id_producto DESC";
        $res = $this->db->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM productos WHERE id_producto=?");
        $stmt->bind_param("i",$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function create($nombre,$categoria,$proveedor,$precio,$stock){
        $stmt = $this->db->prepare("INSERT INTO productos (nombre,id_categoria,id_proveedor,precio,stock) VALUES (?,?,?,?,?)");
        $stmt->bind_param("siidi",$nombre,$categoria,$proveedor,$precio,$stock);
        // small compatibility fix: bind_param formatting
        $stmt = $this->db->prepare("INSERT INTO productos (nombre,id_categoria,id_proveedor,precio,stock) VALUES (?,?,?,?,?)");
        $stmt->bind_param("siiid",$nombre,$categoria,$proveedor,$precio,$stock);
        return $stmt->execute();
    }

    public function update($id,$nombre,$categoria,$proveedor,$precio,$stock){
        $stmt = $this->db->prepare("UPDATE productos SET nombre=?, id_categoria=?, id_proveedor=?, precio=?, stock=? WHERE id_producto=?");
        $stmt->bind_param("siiidi",$nombre,$categoria,$proveedor,$precio,$stock,$id);
        $stmt = $this->db->prepare("UPDATE productos SET nombre=?, id_categoria=?, id_proveedor=?, precio=?, stock=? WHERE id_producto=?");
        $stmt->bind_param("siiidi",$nombre,$categoria,$proveedor,$precio,$stock,$id);
        return $stmt->execute();
    }

    public function delete($id){
        $stmt = $this->db->prepare("DELETE FROM productos WHERE id_producto=?");
        $stmt->bind_param("i",$id); return $stmt->execute();
    }

    public function changeStock($id, $cantidad, $modo = 'add') {
        if ($modo === 'add') {
            $stmt = $this->db->prepare("UPDATE productos SET stock = stock + ? WHERE id_producto = ?");
            $stmt->bind_param("ii",$cantidad,$id);
        } else {
            $stmt = $this->db->prepare("UPDATE productos SET stock = stock - ? WHERE id_producto = ? AND stock >= ?");
            $stmt->bind_param("iii",$cantidad,$id,$cantidad);
        }
        $stmt->execute();
        return $stmt->affected_rows > 0;
    }
}
