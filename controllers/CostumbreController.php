<?php
require_once __DIR__.'/../models/CostumbreModel.php';
class CostumbreController {
    private $model;
    public function __construct() {
        $this->model = new CostumbreModel();
    }
    public function index() {
        $costumbres = $this->model->listar();
        include __DIR__.'/../views/costumbre/listar.php';
    }
    public function crear() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->crear($_POST);
            header('Location: index.php?controller=costumbre&action=index');
            exit;
        } else {
            include __DIR__.'/../views/costumbre/formulario.php';
        }
    }
    public function editar() {
        $id = $_GET['id'] ?? null;
        if (!$id) { echo 'ID requerido'; return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->actualizar($id, $_POST);
            header('Location: index.php?controller=costumbre&action=index');
            exit;
        }
        $costumbre = $this->model->obtener($id);
        include __DIR__.'/../views/costumbre/formulario.php';
    }
    public function eliminar() {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->model->eliminar($id);
        }
        header('Location: index.php?controller=costumbre&action=index');
        exit;
    }
}
?>