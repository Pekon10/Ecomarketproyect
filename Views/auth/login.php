<?php require __DIR__ . '/../header.php'; ?>
<div class="container d-flex justify-content-center align-items-center" style="min-height:70vh;">
  <div class="card p-4 shadow" style="max-width:420px; width:100%;">
    <h4 class="mb-3 text-center">Iniciar sesión</h4>
    <?php if(!empty($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
    <form method="post" action="index.php?action=login">
      <div class="mb-2"><input class="form-control" type="text" name="usuario" placeholder="Usuario" required></div>
      <div class="mb-2"><input class="form-control" type="password" name="password" placeholder="Contraseña" required></div>
      <button class="btn btn-primary w-100" type="submit">Entrar</button>
    </form>
    <div class="text-center mt-3 text-muted small"></div>
  </div>
</div>
<?php require __DIR__ . '/../footer.php'; ?>
