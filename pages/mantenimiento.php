<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mantenimiento | ComidAPP</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="../styles.css" rel="stylesheet">
</head>
<body>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="container py-5" style="max-width: 900px;">
  <div class="card shadow-sm border-0">
    <div class="card-body p-5 text-center">

      <div class="mb-3">
        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2">
          <i class="fa-solid fa-screwdriver-wrench me-2"></i> Mantenimiento
        </span>
      </div>

      <h1 class="mb-2" style="font-weight: 800;">
        Estamos cocinando esta función 🍔
      </h1>

      <p class="text-muted mb-4" style="font-size: 1.05rem;">
        Esta sección se encuentra en mantenimiento. Próximamente será implementada.
        Por favor, tené paciencia: estamos creciendo y mejorando ComidAPP para vos.
      </p>

      <div class="d-flex justify-content-center gap-2 flex-wrap">
        <a href="../indexApp.php" class="btn btn-danger">
          <i class="fa-solid fa-house me-2"></i> Volver al inicio
        </a>
        <a href="./Informacion.php" class="btn btn-outline-secondary">
          <i class="fa-solid fa-envelope me-2"></i> Informacion
        </a>
      </div>

    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
