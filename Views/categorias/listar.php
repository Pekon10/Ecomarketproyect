<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>Categorías</h4>
    <a href="index.php?action=categoria_create" class="btn btn-success">Nueva categoría</a>
  </div>
  <table class="table">
    <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach($cats as $c): ?>
      <tr>
        <td><?php echo $c['id_categoria']; ?></td>
        <td><?php echo htmlspecialchars($c['nombre']); ?></td>
        <td><?php echo htmlspecialchars($c['descripcion']); ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="index.php?action=categoria_edit&id=<?php echo $c['id_categoria']; ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="index.php?action=categoria_delete&id=<?php echo $c['id_categoria']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
