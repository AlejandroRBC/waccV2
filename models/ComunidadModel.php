<?php
require_once __DIR__.'/../core/Database.php';
class ComunidadModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getInstance();
    }
    public function crear($data) {
        $stmt = $this->pdo->prepare("INSERT INTO comunidades (nombre, ubicacion, descripcion) VALUES (:nombre, :ubicacion, :descripcion)");
        $stmt->execute([':nombre'=>$data['nombre'], ':ubicacion'=>$data['ubicacion'], ':descripcion'=>$data['descripcion']]);
        return $this->pdo->lastInsertId();
    }
    public function listar() {
        return $this->pdo->query("SELECT * FROM comunidades ORDER BY nombre")->fetchAll();
    }
    public function obtener($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM comunidades WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
    public function actualizar($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE comunidades SET nombre=:nombre, ubicacion=:ubicacion, descripcion=:descripcion WHERE id=:id");
        return $stmt->execute([':nombre'=>$data['nombre'], ':ubicacion'=>$data['ubicacion'], ':descripcion'=>$data['descripcion'], ':id'=>$id]);
    }
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM comunidades WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>