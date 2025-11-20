<?php
require_once __DIR__.'/../core/Database.php';
class ParticipanteModel {
    private $pdo;
    public function __construct() {
        $this->pdo = Database::getInstance();
    }
    public function crear($data) {
        $stmt = $this->pdo->prepare("INSERT INTO participantes (nombre, rol, comunidad_id) VALUES (:nombre, :rol, :comunidad_id)");
        $stmt->execute([':nombre'=>$data['nombre'], ':rol'=>$data['rol'], ':comunidad_id'=>$data['comunidad_id']]);
        return $this->pdo->lastInsertId();
    }
    public function listar() {
        $stmt = $this->pdo->query("SELECT p.*, c.nombre as comunidad FROM participantes p LEFT JOIN comunidades c ON p.comunidad_id=c.id ORDER BY p.nombre");
        return $stmt->fetchAll();
    }
    public function obtener($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM participantes WHERE id = :id");
        $stmt->execute([':id'=>$id]);
        return $stmt->fetch();
    }
    public function actualizar($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE participantes SET nombre=:nombre, rol=:rol, comunidad_id=:comunidad_id WHERE id=:id");
        return $stmt->execute([':nombre'=>$data['nombre'], ':rol'=>$data['rol'], ':comunidad_id'=>$data['comunidad_id'], ':id'=>$id]);
    }
    public function eliminar($id) {
        $stmt = $this->pdo->prepare("DELETE FROM participantes WHERE id=:id");
        return $stmt->execute([':id'=>$id]);
    }
}
?>