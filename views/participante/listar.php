<?php include __DIR__.'/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Participantes</h2>
  <a class="btn btn-success" href="index.php?controller=participante&action=crear">Nuevo Participante</a>
</div>
<table class="table">
  <thead><tr><th>Nombre</th><th>Rol</th><th>Comunidad</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($participantes as $p): ?>
    <tr>
      <td><?=htmlspecialchars($p['nombre'])?></td>
      <td><?=htmlspecialchars($p['rol'])?></td>
      <td><?=htmlspecialchars($p['comunidad'])?></td>
      <td>
        <a class="btn btn-sm btn-primary" href="index.php?controller=participante&action=editar&id=<?=$p['id']?>">Editar</a>
        <a class="btn btn-sm btn-danger" href="index.php?controller=participante&action=eliminar&id=<?=$p['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__.'/../layouts/footer.php'; ?>