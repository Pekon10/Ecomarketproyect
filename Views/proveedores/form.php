<div class="container mt-4">
  <h4><?php echo isset($prov) ? "Editar proveedor" : "Nuevo proveedor"; ?></h4>
  <form method="post" action="">
    <div class="mb-2"><label>Nombre</label><input class="form-control" name="nombre" required value="<?php echo $prov['nombre'] ?? ''; ?>"></div>
    <div class="mb-2"><label>RUC</label><input class="form-control" name="ruc" value="<?php echo $prov['ruc'] ?? ''; ?>"></div>
    <div class="mb-2"><label>Teléfono</label><input class="form-control" name="telefono" value="<?php echo $prov['telefono'] ?? ''; ?>"></div>
    <div class="mb-2"><label>Dirección</label><input class="form-control" name="direccion" value="<?php echo $prov['direccion'] ?? ''; ?>"></div>
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="index.php?action=proveedores">Cancelar</a>
  </form>
</div>
