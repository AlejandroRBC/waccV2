<?php include __DIR__.'/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Comunidades</h2>
  <a class="btn btn-success" href="index.php?controller=comunidad&action=crear">Nueva Comunidad</a>
</div>
<table class="table table-striped">
  <thead><tr><th>Nombre</th><th>Ubicación</th><th>Acciones</th></tr></thead>
  <tbody>
  <?php foreach($comunidades as $com): ?>
    <tr>
      <td><?=htmlspecialchars($com['nombre'])?></td>
      <td><?=htmlspecialchars($com['ubicacion'])?></td>
      <td>
        <a class="btn btn-sm btn-primary" href="index.php?controller=comunidad&action=editar&id=<?=$com['id']?>">Editar</a>
        <a class="btn btn-sm btn-danger" href="index.php?controller=comunidad&action=eliminar&id=<?=$com['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
<?php include __DIR__.'/../layouts/footer.php'; ?>