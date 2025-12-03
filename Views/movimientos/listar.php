<div class="container mt-4">
  <div class="d-flex justify-content-between mb-3">
    <h4>Movimientos de Inventario</h4>
    <div>
      <a href="index.php?action=movimiento_entrada" class="btn btn-success">Nueva entrada</a>
      <a href="index.php?action=movimiento_salida" class="btn btn-danger">Nueva salida</a>
    </div>
  </div>

  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Fecha</th><th>Producto</th><th>Tipo</th><th>Cantidad</th><th>Usuario</th><th>Motivo</th></tr></thead>
    <tbody>
    <?php foreach($movs as $m): ?>
      <tr>
        <td><?php echo $m['id_movimiento']; ?></td>
        <td><?php echo $m['fecha']; ?></td>
        <td><?php echo htmlspecialchars($m['producto']); ?></td>
        <td><?php echo htmlspecialchars($m['tipo']); ?></td>
        <td><?php echo $m['cantidad']; ?></td>
        <td><?php echo htmlspecialchars($m['usuario']); ?></td>
        <td><?php echo htmlspecialchars($m['motivo']); ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table>
</div>
