<div class="container mt-4">
  <h4>Registrar salida</h4>
  <form method="post" action="">
    <div class="mb-2">
      <label>Producto</label>
      <select name="id_producto" class="form-control" required>
        <option value="">-- Seleccionar --</option>
        <?php foreach($productos as $p): ?>
          <option value="<?php echo $p['id_producto']; ?>"><?php echo htmlspecialchars($p['nombre'].' (stock: '.$p['stock'].')'); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-2"><label>Cantidad</label><input class="form-control" name="cantidad" type="number" min="1" required></div>
    <div class="mb-2"><label>Motivo</label><input class="form-control" name="motivo" placeholder="Venta, Merma, Vencimiento..."></div>
    <button class="btn btn-danger">Registrar salida</button>
    <a class="btn btn-secondary" href="index.php?action=movimientos">Cancelar</a>
  </form>
</div>
