<?php
require_once __DIR__.'/../core/Database.php';
class FestividadModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getInstance();
    }
    public function crear($data) {
        $stmt = $this->pdo->prepare("INSERT INTO festividades (nombre, fecha, comunidad_id, descripcion) VALUES (:nombre, :fecha, :comunidad_id, :descripcion)");
        $stmt->execute([':nombre'=>$data['nombre'], ':fecha'=>$data['fecha'], ':comunidad_id'=>$data['comunidad_id'], ':descripcion'=>$data['descripcion']]);
        return $this->pdo->lastInsertId();
    }
    public function listar() {
        $stmt = $this->pdo->query("SELECT f.*, c.nombre as comunidad FROM festividades f LEFT JOIN comunidades c ON f.comunidad_id=c.id ORDER BY f.fecha DESC");
        return $stmt->fetchAll();
    }
    public function obtener($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM festividades WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
    public function actualizar($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE festividades SET nombre=:nombre, fecha=:fecha, comunidad_id=:comunidad_id, descripcion=:descripcion WHERE id=:id");
        return $stmt->execute([':nombre'=>$data['nombre'], ':fecha'=>$data['fecha'], ':comunidad_id'=>$data['comunidad_id'], ':descripcion'=>$data['descripcion'], ':id'=>$id]);
    }
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM festividades WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>