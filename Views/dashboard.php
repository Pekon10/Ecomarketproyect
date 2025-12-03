<div class="container mt-4">
  <div class="row">
    <div class="col-md-8">
      <div class="d-flex justify-content-between align-items-center">
        <h3 class="mb-3">Dashboard</h3>
        <small class="text-muted">Resumen rápido</small>
      </div>

      <div class="row g-3">
        <div class="col-md-4">
          <div class="card card-quick p-3 text-center">
            <i class="bi bi-box-seam" style="font-size:32px"></i>
            <h5 class="mt-2">Productos</h5>
            <a href="index.php?action=productos" class="btn btn-sm btn-primary mt-2">Ver</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card card-quick p-3 text-center">
            <i class="bi bi-people" style="font-size:32px"></i>
            <h5 class="mt-2">Proveedores</h5>
            <a href="index.php?action=proveedores" class="btn btn-sm btn-success mt-2">Ver</a>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card card-quick p-3 text-center">
            <i class="bi bi-activity" style="font-size:32px"></i>
            <h5 class="mt-2">Movimientos</h5>
            <a href="index.php?action=movimientos" class="btn btn-sm btn-warning mt-2">Ver</a>
          </div>
        </div>
      </div>

    </div>

    <div class="col-md-4">
      <div class="card p-3">
        <h6>Últimos movimientos</h6>
        <?php
          // mostrar 5 últimos movimientos (rápido)
          $conn = (new Conexion())->getConnection();
          $res = $conn->query("SELECT m.*, p.nombre AS producto FROM movimientos m LEFT JOIN productos p ON m.id_producto=p.id_producto ORDER BY m.fecha DESC LIMIT 5");
          while($r = $res->fetch_assoc()):
        ?>
        <div class="border-bottom py-2">
          <div class="small"><?php echo htmlspecialchars($r['producto']); ?> — <strong><?php echo $r['tipo']; ?></strong></div>
          <div class="text-muted small"><?php echo $r['cantidad']; ?> unidades — <?php echo $r['fecha']; ?></div>
        </div>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>
