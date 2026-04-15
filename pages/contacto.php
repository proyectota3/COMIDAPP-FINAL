<?php
// Iniciar sesión siempre antes de enviar HTML
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMIDAPP</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tu CSS -->
    <link href="../styles.css" rel="stylesheet">
</head>
<body>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>


<!-- CONTENIDO PRINCIPAL -->
<main class="container mt-5 flex-grow-1">

    <h1 class="text-center mb-4">Contáctanos</h1>

    <div class="row">
        <div class="col-md-6">

            <!--  ALERTAS (OK / DUP / ERROR) -->
            <?php if (isset($_GET['ok']) && $_GET['ok'] == 1): ?>
                <div class="alert alert-success">
                    ¡Tu solicitud fue enviada correctamente! Un administrador la revisará.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['dup']) && $_GET['dup'] == 1): ?>
                <div class="alert alert-warning">
                    Ya existe una solicitud pendiente con ese RUT o mail. Un administrador la revisará.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['e'])): ?>
                <div class="alert alert-danger">
                No se pudo enviar la solicitud:
                    <strong><?php echo htmlspecialchars($_GET['e']); ?></strong>
                </div>
            <?php endif; ?>

            <!-- FORMULARIO -->
            <form method="POST" action="../controlador/solicitud.php" class="mt-3">
                <input type="hidden" name="solicitud" value="1">

                <div class="mb-3">
                    <label for="RUT" class="form-label">RUT de la empresa</label>
                    <input type="text" class="form-control" id="RUT" name="RUT"
                        placeholder="Ej: 11111111111" required>
                </div>

                <div class="mb-3">
                    <label for="Nombre" class="form-label">Razón social</label>
                    <input type="text" class="form-control" id="Nombre" name="Nombre"
                        placeholder="Nombre o razón social del negocio" required>
                </div>

                <div class="mb-3">
                    <label for="Direccion" class="form-label">Domicilio fiscal</label>
                    <input type="text" class="form-control" id="Direccion" name="Direccion"
                        placeholder="Dirección fiscal del negocio" required>
                </div>

                <div class="mb-3">
                    <label for="Telefono" class="form-label">Teléfono</label>
                    <input type="text" class="form-control" id="Telefono" name="Telefono"
                        placeholder="Ej: 099123456" required>
                </div>

                <div class="mb-4">
                    <label for="Mail" class="form-label">Correo electrónico</label>
                    <input type="email" class="form-control" id="Mail" name="Mail"
                        placeholder="Correo de contacto" required>
                </div>

                <button type="submit" class="btn btn-danger w-100" name="btnEnviar">
                    Enviar
                </button>
            </form>

        </div>

        <div class="col-md-6">

            <h4>Información de Contacto</h4>
            <p><strong>Dirección:</strong> UTU Instituto Tecnológico ITI, Mercedes 1131, Montevideo, Uruguay</p>
            <p><strong>Teléfono:</strong> +598 93 754 113</p>
            <p><strong>Email:</strong> soporte@comidapp.com</p>

            <h4>Ubicación</h4>
            <div class="map-responsive">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3276.694156432854!2d-56.19385482511051!3d-34.90360627322138!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x959f81e6bc53d73f%3A0x8fe63b2149bde905!2sMercedes%201131%2C%2011100%20Montevideo%2C%20Uruguay!5e0!3m2!1ses!2suy!4v1698768121206!5m2!1ses!2suy"
                    width="100%" height="250" frameborder="0" style="border:0;" allowfullscreen="">
                </iframe>
            </div>

        </div>
    </div>
</main>

<!-- FOOTER -->
<footer class="footer bg-danger text-center text-white py-3 mt-5">
    <div class="container">
        <p class="mb-0">© 2024 ComidApp. Derechos Reservados, Uruguay.</p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
