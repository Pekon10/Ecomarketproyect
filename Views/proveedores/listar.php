<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3"><h4>Proveedores</h4><a href="index.php?action=proveedor_create" class="btn btn-success">Nuevo proveedor</a></div>
  <table class="table">
    <thead><tr><th>ID</th><th>Nombre</th><th>RUC</th><th>Teléfono</th><th>Dirección</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach($list as $p): ?>
      <tr>
        <td><?php echo $p['id_proveedor']; ?></td>
        <td><?php echo htmlspecialchars($p['nombre']); ?></td>
        <td><?php echo htmlspecialchars($p['ruc']); ?></td>
        <td><?php echo htmlspecialchars($p['telefono']); ?></td>
        <td><?php echo htmlspecialchars($p['direccion']); ?></td>
        <td>
          <a class="btn btn-sm btn-primary" href="index.php?action=proveedor_edit&id=<?php echo $p['id_proveedor']; ?>">Editar</a>
          <a class="btn btn-sm btn-danger" href="index.php?action=proveedor_delete&id=<?php echo $p['id_proveedor']; ?>" onclick="return confirm('Eliminar?')">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>
