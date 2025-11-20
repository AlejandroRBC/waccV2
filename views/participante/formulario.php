<?php include __DIR__.'/../layouts/header.php'; ?>
<?php $editing = isset($participante); ?>
<h2><?= $editing ? 'Editar Participante' : 'Nuevo Participante' ?></h2>
<form method="POST" action="">
  <div class="mb-3"><label class="form-label">Nombre</label>
    <input name="nombre" required class="form-control" value="<?= $editing ? htmlspecialchars($participante['nombre']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Rol</label>
    <input name="rol" class="form-control" value="<?= $editing ? htmlspecialchars($participante['rol']) : '' ?>"></div>
  <div class="mb-3"><label class="form-label">Comunidad</label>
    <select name="comunidad_id" class="form-select" required>
      <option value="">-- Seleccionar --</option>
      <?php foreach($comunidades as $c): ?>
        <option value="<?=$c['id']?>" <?= $editing && $participante['comunidad_id']==$c['id'] ? 'selected' : '' ?>><?=htmlspecialchars($c['nombre'])?></option>
      <?php endforeach; ?>
    </select></div>
  <button class="btn btn-success">Guardar</button>
  <a class="btn btn-secondary" href="index.php?controller=participante&action=index">Cancelar</a>
</form>
<?php include __DIR__.'/../layouts/footer.php'; ?>