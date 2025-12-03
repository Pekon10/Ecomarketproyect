<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>EcoMarket - Inventario</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    .card-quick { transition: transform .12s; }
    .card-quick:hover { transform: translateY(-6px); }
  </style>
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container-fluid">
    <a class="navbar-brand" href="index.php?action=home">EcoMarket</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <?php if(isset($_SESSION['user'])): ?>
          <li class="nav-item"><a class="nav-link" href="index.php?action=productos">Productos</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=categorias">Categorías</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=proveedores">Proveedores</a></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=movimientos">Movimientos</a></li>
        <?php endif; ?>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if(isset($_SESSION['user'])): ?>
          <li class="nav-item"><span class="nav-link">Hola, <?php echo htmlspecialchars($_SESSION['user']['nombre']); ?></span></li>
          <li class="nav-item"><a class="nav-link" href="index.php?action=logout">Salir <i class="bi bi-box-arrow-right"></i></a></li>
        <?php else: ?>
          <li class="nav-item"><a class="nav-link" href="index.php?action=login">Iniciar sesión</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
