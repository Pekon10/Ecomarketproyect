<?php
require_once __DIR__ . '/Conexion.php';
class MovimientoModel {
    private $db;
    public function __construct(){ $this->db = (new Conexion())->getConnection(); }

    public function getAll(){
        $sql = "SELECT m.*, p.nombre AS producto, u.nombre AS usuario
                FROM movimientos m
                LEFT JOIN productos p ON m.id_producto=p.id_producto
                LEFT JOIN usuarios u ON m.id_usuario=u.id_usuario
                ORDER BY m.fecha DESC";
        $res = $this->db->query($sql);
        return $res->fetch_all(MYSQLI_ASSOC);
    }

    public function create($id_producto,$tipo,$cantidad,$motivo,$id_usuario){
        $stmt = $this->db->prepare("INSERT INTO movimientos (id_producto,tipo,cantidad,motivo,id_usuario) VALUES (?,?,?,?,?)");
        $stmt->bind_param("isisi",$id_producto,$tipo,$cantidad,$motivo,$id_usuario);
        if (!$stmt->execute()) return false;
        // actualizar stock en productos
        $prod = new ProductoModel();
        if ($tipo === 'entrada') return $prod->changeStock($id_producto,$cantidad,'add');
        else return $prod->changeStock($id_producto,$cantidad,'sub');
    }

    public function getById($id){
        $stmt = $this->db->prepare("SELECT * FROM movimientos WHERE id_movimiento=?");
        $stmt->bind_param("i",$id); $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
}
