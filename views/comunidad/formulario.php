<?php include __DIR__.'/../layouts/header.php'; ?>
<?php $editing = isset($comunidad); ?>
<h2><?= $editing ? 'Editar Comunidad' : 'Nueva Comunidad' ?></h2>
<form method="POST" action="">
  <div class="mb-3"><label class="form-label">Nombre</label>
    <input name="nombre" required class="form-control" value="<?= $editing ? htmlspecialchars($comunidad['nombre']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Ubicación</label>
    <input name="ubicacion" class="form-control" value="<?= $editing ? htmlspecialchars($comunidad['ubicacion']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control"><?= $editing ? htmlspecialchars($comunidad['descripcion']) : '' ?></textarea></div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="index.php?controller=comunidad&action=index">Cancelar</a>
</form>
<?php include __DIR__.'/../layouts/footer.php'; ?>