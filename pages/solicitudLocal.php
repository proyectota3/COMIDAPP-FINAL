<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo empresa
if (!isset($_SESSION['id'], $_SESSION['rol']) || (int)$_SESSION['rol'] !== 2) {
    header("Location: ../loginApp.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Solicitar nuevo local - ComidAPP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../styles.css" rel="stylesheet">
</head>
<body>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Solicitar nuevo local</h2>
        <a href="./misLocales.php" class="btn btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Volver
        </a>
    </div>

    <?php if (isset($_GET['ok']) && $_GET['ok'] == 1): ?>
        <div class="alert alert-success">
            Solicitud enviada. Un administrador la revisará.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['dup']) && $_GET['dup'] == 1): ?>
        <div class="alert alert-warning">
            Ya existe un local igual o una solicitud pendiente con esos datos.
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['e'])): ?>
        <div class="alert alert-danger">
            Error: <strong><?php echo htmlspecialchars($_GET['e']); ?></strong>
        </div>
    <?php endif; ?>

    <form method="POST" action="../controlador/solicitudLocal.php" class="card p-4 shadow-sm">
        <input type="hidden" name="solicitud_local" value="1">

        <div class="mb-3">
            <label class="form-label">Nombre del local</label>
            <input type="text" class="form-control" name="Nombre" maxlength="60" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Dirección del local</label>
            <input type="text" class="form-control" name="Direccion" maxlength="100" required>
        </div>

        <div class="mb-3">
            <label class="form-label">¿Tiene delivery?</label>
            <select class="form-select" name="Delivery" required>
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Foto (URL) (opcional)</label>
            <input type="url" class="form-control" name="Foto" maxlength="500" placeholder="https://...">
        </div>

        <button type="submit" class="btn btn-success w-100">
            <i class="fa-solid fa-paper-plane me-1"></i> Enviar solicitud
        </button>
    </form>

</main>

<footer class="footer bg-danger text-center text-white py-3 mt-5">
    <div class="container">
        <p class="mb-0">© 2024 ComidApp. Derechos Reservados, Uruguay.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
