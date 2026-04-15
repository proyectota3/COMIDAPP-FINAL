<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = require_once "../controlador/perfilControlador.php";
$tipo    = $data["tipo"] ?? "desconocido";
$perfil  = $data["perfil"] ?? null;
$mensaje = $data["mensaje"] ?? "";
$error   = $data["error"] ?? "";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfil | ComidAPP</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../styles.css" rel="stylesheet">
</head>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<body>
<div class="container py-4" style="max-width: 900px;">
    <h2 class="mb-3"><i class="fa-solid fa-user"></i> Mi Perfil</h2>

    <?php if (!empty($mensaje)): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($mensaje); ?></div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <?php if (!$perfil): ?>
        <div class="alert alert-warning">No se encontraron datos del perfil.</div>
    <?php else: ?>
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="mb-3">
                    <?php echo ($tipo === "empresa") ? "Datos de la empresa" : "Datos del cliente"; ?>
                </h5>

                <form method="POST" action="">
                    <input type="hidden" name="accion" value="guardar_direccion">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre</label>
                            <input class="form-control" disabled
                                value="<?php echo htmlspecialchars($perfil['Nombre'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Mail</label>
                            <input class="form-control" disabled
                                value="<?php echo htmlspecialchars($perfil['Mail'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Dirección</label>
                            <input class="form-control"
                                name="direccion"
                                autocomplete="street-address"
                                value="<?php echo htmlspecialchars($perfil['Direccion'] ?? ''); ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Rol</label>
                            <input class="form-control" disabled
                                value="<?php echo htmlspecialchars($perfil['RolNombre'] ?? ''); ?>">
                        </div>

                        <div class="col-12 mt-2 d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="fa-solid fa-floppy-disk"></i> Guardar dirección
                            </button>

                            <a class="btn btn-outline-secondary" href="./cambiarPassCli.php">
                                <i class="fa-solid fa-key"></i> ¿Querés cambiar la contraseña?
                            </a>
                        </div>
                    </div>
                </form>

            </div>
        </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>