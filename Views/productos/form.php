<div class="container mt-4">
  <h4><?php echo isset($producto) ? "Editar producto" : "Nuevo producto"; ?></h4>
  <form method="post" action="">
    <div class="row">
      <div class="col-md-6 mb-2">
        <label>Nombre</label>
        <input class="form-control" name="nombre" required value="<?php echo $producto['nombre'] ?? ''; ?>">
      </div>
      <div class="col-md-6 mb-2">
        <label>Categoría</label>
        <select name="id_categoria" class="form-control">
          <option value="">-- Seleccionar --</option>
          <?php foreach($cats as $c): ?>
            <option value="<?php echo $c['id_categoria']; ?>" <?php echo (isset($producto) && $producto['id_categoria']==$c['id_categoria'])?'selected':''; ?>><?php echo htmlspecialchars($c['nombre']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-6 mb-2">
        <label>Proveedor</label>
        <select name="id_proveedor" class="form-control">
          <option value="">-- Seleccionar --</option>
          <?php foreach($provs as $pr): ?>
            <option value="<?php echo $pr['id_proveedor']; ?>" <?php echo (isset($producto) && $producto['id_proveedor']==$pr['id_proveedor'])?'selected':''; ?>><?php echo htmlspecialchars($pr['nombre']); ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3 mb-2">
        <label>Precio</label>
        <input class="form-control" name="precio" type="number" step="0.01" value="<?php echo $producto['precio'] ?? ''; ?>">
      </div>

      <div class="col-md-3 mb-2">
        <label>Stock</label>
        <input class="form-control" name="stock" type="number" value="<?php echo $producto['stock'] ?? 0; ?>">
      </div>
    </div>

    <div class="mt-3">
      <button class="btn btn-primary" type="submit">Guardar</button>
      <a class="btn btn-secondary" href="index.php?action=productos">Cancelar</a>
    </div>
  </form>
</div>
