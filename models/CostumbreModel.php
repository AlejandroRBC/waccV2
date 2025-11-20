<?php
require_once __DIR__.'/../core/Database.php';
class CostumbreModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getInstance();
    }
    public function crear($data) {
        $sql = "INSERT INTO costumbres (nombre, descripcion, origen, fecha_registro) VALUES (:nombre, :descripcion, :origen, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':nombre'=>$data['nombre'],
            ':descripcion'=>$data['descripcion'],
            ':origen'=>$data['origen']
        ]);
        return $this->pdo->lastInsertId();
    }
    public function listar() {
        $stmt = $this->pdo->query("SELECT * FROM costumbres ORDER BY fecha_registro DESC");
        return $stmt->fetchAll();
    }
    public function obtener($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM costumbres WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
    public function actualizar($id, $data) {
        $sql = "UPDATE costumbres SET nombre=:nombre, descripcion=:descripcion, origen=:origen WHERE id=:id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':nombre'=>$data['nombre'], ':descripcion'=>$data['descripcion'], ':origen'=>$data['origen'], ':id'=>$id]);
    }
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM costumbres WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>