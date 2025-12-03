<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>Productos</h4>
    <div>
      <a href="index.php?action=producto_create" class="btn btn-success">Nuevo producto</a>
      <a href="index.php?action=productos" class="btn btn-outline-secondary">Actualizar</a>
    </div>
  </div>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Proveedor</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr></thead>
    <tbody>
    <?php foreach($productos as $p): ?>
      <tr>
        <td><?php echo $p['id_producto']; ?></td>
        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
        <td><?php echo htmlspecialchars($p['categoria']); ?></td>
        <td><?php echo htmlspecialchars($p['proveedor']); ?></td>
        <td>S/ <?php echo number_format($p['precio'],2); ?></td>
        <td><?php echo $p['stock']; ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="index.php?action=producto_edit&id=<?php echo $p['id_producto']; ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="index.php?action=producto_delete&id=<?php echo $p['id_producto']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
