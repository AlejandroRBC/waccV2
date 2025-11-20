<?php
require_once __DIR__.'/../models/ParticipanteModel.php';
require_once __DIR__.'/../models/ComunidadModel.php';
class ParticipanteController {
    private $model;
    private $comModel;
    public function __construct() {
        $this->model = new ParticipanteModel();
        $this->comModel = new ComunidadModel();
    }
    public function index() {
        $participantes = $this->model->listar();
        include __DIR__.'/../views/participante/listar.php';
    }
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crear($_POST);
            header('Location: index.php?controller=participante&action=index');
            exit;
        } else {
            $comunidades = $this->comModel->listar();
            include __DIR__.'/../views/participante/formulario.php';
        }
    }
    public function editar() {
        $id = $_GET['id'] ?? null;
        if (!$id) { echo 'ID requerido'; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->actualizar($id, $_POST);
            header('Location: index.php?controller=participante&action=index');
            exit;
        }
        $participante = $this->model->obtener($id);
        $comunidades = $this->comModel->listar();
        include __DIR__.'/../views/participante/formulario.php';
    }
    public function eliminar() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->eliminar($id);
        }
        header('Location: index.php?controller=participante&action=index');
        exit;
    }
}
?>