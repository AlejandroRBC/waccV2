<?php include __DIR__.'/../layouts/header.php'; ?>
<?php
$editing = isset($costumbre);
$title = $editing ? 'Editar Costumbre' : 'Nueva Costumbre';
?>
<h2><?=$title?></h2>
<form method="POST" action="">
  <div class="mb-3">
    <label class="form-label">Nombre</label>
    <input name="nombre" required class="form-control" value="<?= $editing ? htmlspecialchars($costumbre['nombre']) : '' ?>">
  </div>
  <div class="mb-3">
    <label class="form-label"></label>
    <input name="origen" class="form-control" value="<?= $editing ? htmlspecialchars($costumbre['origen']) : '' ?>">
  </div>
  <div class="mb-3">
    <label class="form-label">Descripción</label>
    <textarea name="descripcion" rows="6" class="form-control"><?= $editing ? htmlspecialchars($costumbre['descripcion']) : '' ?></textarea>
  </div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="index.php?controller=costumbre&action=index">Cancelar</a>
</form>
<?php include __DIR__.'/../layouts/footer.php'; ?>