<?php include __DIR__.'/../layouts/header.php'; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Costumbres</h2>
  <a class="btn btn-success" href="index.php?controller=costumbre&action=crear">Nueva Costumbre</a>
</div>

<?php if (!empty($costumbres)): ?>
  <div class="row">
  <?php foreach($costumbres as $c): ?>
    <div class="col-md-6">
      <div class="card mb-3 shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><?=htmlspecialchars($c['nombre'])?></h5>
          <h6 class="card-subtitle mb-2 text-muted"><?=htmlspecialchars($c['origen'])?> — <?=htmlspecialchars($c['fecha_registro'])?></h6>
          <p class="card-text"><?=nl2br(htmlspecialchars($c['descripcion']))?></p>
          <a class="btn btn-primary btn-sm" href="index.php?controller=costumbre&action=editar&id=<?=$c['id']?>">Editar</a>
          <a class="btn btn-danger btn-sm" href="index.php?controller=costumbre&action=eliminar&id=<?=$c['id']?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  </div>
<?php else: ?>
  <p>No hay costumbres registradas.</p>
<?php endif; ?>

<?php include __DIR__.'/../layouts/footer.php'; ?>