<?php include __DIR__.'/../layouts/header.php'; ?>
<?php $editing = isset($festividad); ?>
<h2><?= $editing ? 'Editar Festividad' : 'Nueva Festividad' ?></h2>
<form method="POST" action="">
  <div class="mb-3"><label class="form-label">Nombre</label>
    <input name="nombre" required class="form-control" value="<?= $editing ? htmlspecialchars($festividad['nombre']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Fecha</label>
    <input type="date" name="fecha" class="form-control" value="<?= $editing ? htmlspecialchars($festividad['fecha']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Comunidad</label>
    <select name="comunidad_id" class="form-select" required>
      <option value="">-- Seleccionar --</option>
      <?php foreach($comunidades as $c): ?>
        <option value="<?=$c['id']?>" <?= $editing && $festividad['comunidad_id']==$c['id'] ? 'selected' : '' ?>><?=htmlspecialchars($c['nombre'])?></option>
      <?php endforeach; ?>
    </select></div>
  <div class="mb-3"><label class="form-label">Descripción</label>
    <textarea name="descripcion" class="form-control"><?= $editing ? htmlspecialchars($festividad['descripcion']) : '' ?></textarea></div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="index.php?controller=festividad&action=index">Cancelar</a>
</form>
<?php include __DIR__.'/../layouts/footer.php'; ?>