<?php include __DIR__.'/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Festividades</h2>
  <a class="btn btn-success" href="index.php?controller=festividad&action=crear">Nueva Festividad</a>
</div>
<table class="table">
  <thead><tr><th>Nombre</th><th>Fecha</th><th>Comunidad</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($festividades as $f): ?>
    <tr>
      <td><?=htmlspecialchars($f['nombre'])?></td>
      <td><?=htmlspecialchars($f['fecha'])?></td>
      <td><?=htmlspecialchars($f['comunidad'])?></td>
      <td>
        <a class="btn btn-sm btn-primary" href="index.php?controller=festividad&action=editar&id=<?=$f['id']?>">Editar</a>
        <a class="btn btn-sm btn-danger" href="index.php?controller=festividad&action=eliminar&id=<?=$f['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__.'/../layouts/footer.php'; ?>