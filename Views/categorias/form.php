<div class="container mt-4">
  <h4><?php echo isset($categoria) ? "Editar categoría" : "Nueva categoría"; ?></h4>
  <form method="post" action="">
    <div class="mb-2"><label>Nombre</label><input class="form-control" name="nombre" required value="<?php echo $categoria['nombre'] ?? ''; ?>"></div>
    <div class="mb-2"><label>Descripción</label><input class="form-control" name="descripcion" value="<?php echo $categoria['descripcion'] ?? ''; ?>"></div>
    <button class="btn btn-primary">Guardar</button>
    <a class="btn btn-secondary" href="index.php?action=categorias">Cancelar</a>
  </form>
</div>
