<?php
// Ejecuto el controlador
$data = require "../controlador/misLocalesControlador.php";

// Variables que vienen desde el controlador
$locales = $data["locales"];
$cantidadCarrito = $data["cantidadCarrito"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis locales - ComidAPP</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Iconos -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tu CSS -->
    <link href="../styles.css" rel="stylesheet">
</head>

<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<!--  CUERPO DE LA PÁGINA  -->

<div class="container mt-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h2 class="mb-0">Mis locales</h2>

        <!--  BOTÓN NUEVO -->
        <?php if (isset($_SESSION['id']) && isset($_SESSION['rol']) && $_SESSION['rol'] == 2): ?>
            <a href="./solicitudLocal.php" class="btn btn-success">
                <i class="fa-solid fa-plus me-1"></i> SOLICITAR LOCAL
            </a>
        <?php endif; ?>
    </div>

    <?php if (empty($locales)): ?>

        <div class="alert alert-info">Todavía no tienes locales registrados.</div>

    <?php else: ?>

        <div class="row">
            <?php foreach ($locales as $loc): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">

                        <?php if (!empty($loc['Foto'])): ?>
                            <img src="<?php echo htmlspecialchars($loc['Foto']); ?>"
                                class="card-img-top" alt="Foto del local">
                        <?php endif; ?>

                        <div class="card-body">
                            <h5><?php echo htmlspecialchars($loc['Nombre']); ?></h5>
                            <p><strong>Dirección: </strong><?php echo htmlspecialchars($loc['Direccion']); ?></p>
                            <p><strong>Delivery: </strong><?php echo $loc['Delivery'] ? 'Sí' : 'No'; ?></p>

                            <a href="./administrarLocal.php?id=<?php echo $loc['ID']; ?>"
                            class="btn btn-primary">Administrar menú</a>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    <?php endif; ?>

</div>

<footer class="footer bg-danger text-center text-white py-3 mt-4">
    <p class="mb-0">© 2024 ComidApp. Derechos Reservados, Uruguay.</p>
</footer>

</body>
</html>
