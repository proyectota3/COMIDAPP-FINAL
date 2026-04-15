<?php
// loginApp.php (mantiene el estilo OLD + corrige nombres/GET para los controladores nuevos)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Mensajes por GET (alineado a validationApp corregido)
$reg = $_GET['reg'] ?? ''; // existe | mail | ok | error
$log = $_GET['log'] ?? ''; // mail | cred | error
$out = isset($_GET['out']); // logout opcional

// Mensaje post-registro (ya NO mostramos contraseña; solo mail)
$mailGenerado = $_SESSION["mail_generado"] ?? "";
unset($_SESSION["mail_generado"]);

// Para abrir automáticamente el panel correcto
$autoMostrarRegistro = ($reg !== '');
$autoMostrarLogin    = ($log !== '' || $out);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMIDAPP LOGIN</title>

    <!-- Fuente -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <!-- CSS del login (ESTILO ORIGINAL) -->
    <link rel="stylesheet" href="loginApp.css">
</head>
<body>

<main>
    <div class="contenedor__todo">

        <!-- ================= CAJA TRASERA ================= -->
        <div class="caja__trasera">

            <div class="caja__trasera-login">
                <h3>¿Ya tienes una cuenta?</h3>
                <p>Inicia sesión para entrar en la página</p>
                <button id="btn__iniciar-sesion" type="button">Iniciar Sesión</button>
            </div>

            <div class="caja__trasera-register">
                <h3>¿Aún no tienes una cuenta?</h3>
                <p>Regístrate para que puedas iniciar sesión</p>
                <button id="btn__registrarse" type="button">Regístrarse</button>
            </div>

        </div>
        <!-- ================= FIN CAJA TRASERA ================= -->


        <!-- ================= CONTENEDOR DE FORMULARIOS ================= -->
        <div class="contenedor__login-register">

            <!-- ================= FORMULARIO LOGIN ================= -->
            <form action="controlador/validationApp.php"
                class="formulario__login"
                method="POST"
                autocomplete="on">

                <h2>Iniciar Sesión</h2>

                <?php if ($out): ?>
                    <div class="demo-alert">
                        Sesión cerrada.
                    </div>
                <?php endif; ?>

                <?php if ($reg === 'ok'): ?>
                    <div class="demo-alert" style="border-left:4px solid #2ecc71;">
                        <b>Cuenta creada correctamente.</b><br>
                        Revisá tu correo (y spam) para ver la contraseña temporal.<br>
                        <?php if (!empty($mailGenerado)): ?>
                            Mail registrado: <b><?php echo htmlspecialchars($mailGenerado); ?></b>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($log === 'mail'): ?>
                    <p style="color:red; margin-top:10px;">Mail inválido.</p>
                <?php elseif ($log === 'cred'): ?>
                    <p style="color:red; margin-top:10px;">Usuario o contraseña incorrectos.</p>
                <?php elseif ($log === 'disabled'): ?>
                    <p style="color:red; margin-top:10px;">Cuenta deshabilitada. Contactá al administrador.</p>
                <?php elseif ($log === 'error'): ?>
                    <p style="color:red; margin-top:10px;">Error al iniciar sesión.</p>
                <?php endif; ?>

                <!-- Campos login (CORREGIDO: name="mail") -->
                <input type="email" placeholder="Correo Electrónico" name="mail" required autocomplete="email">
                <input type="password" placeholder="Contraseña" name="pass" required autocomplete="current-password">

                <button type="submit">Entrar</button>

            </form>
            <!-- ================= FIN LOGIN ================= -->


            <!-- ================= FORMULARIO REGISTRO ================= -->
            <form action="controlador/registrarApp.php"
                class="formulario__register"
                method="POST"
                autocomplete="on">

                <h2>Regístrarse</h2>

                <input type="text"  placeholder="Nombre completo" name="nombre" required maxlength="80" autocomplete="name">
                <input type="text"  placeholder="Dirección"       name="direccion" required maxlength="120" autocomplete="street-address">
                <input type="email" placeholder="Correo Electrónico" name="mail" required autocomplete="email">

                <button type="submit">Regístrarse</button>

                <!-- Errores / mensajes de registro -->
                <?php if ($reg === 'existe'): ?>
                    <p style="color:red; margin-top:10px;">Ese mail ya está registrado.</p>
                <?php elseif ($reg === 'mail'): ?>
                    <p style="color:red; margin-top:10px;">Mail inválido.</p>
                <?php elseif ($reg === 'error'): ?>
                    <p style="color:red; margin-top:10px;">Error al registrar.</p>
                <?php endif; ?>

                <p style="margin-top:10px; font-size: 0.9rem; opacity: .8;">
                    Se enviará una contraseña temporal a tu correo.
                </p>

            </form>
            <!-- ================= FIN REGISTRO ================= -->

        </div>
        <!-- ================= FIN CONTENEDOR ================= -->

    </div>
</main>

<!-- JS original que controla el cambio Login / Register -->
<script src="loginApp.js"></script>

<!-- Auto-mostrar panel según el resultado -->
<script>
window.addEventListener('DOMContentLoaded', () => {
    const mostrarRegistro = <?php echo $autoMostrarRegistro ? 'true' : 'false'; ?>;
    const mostrarLogin    = <?php echo $autoMostrarLogin ? 'true' : 'false'; ?>;

    // prioridad: si hubo reg, mostramos registro; si hubo log/out, mostramos login
    if (mostrarRegistro) {
        document.getElementById('btn__registrarse')?.click();
    } else if (mostrarLogin) {
        document.getElementById('btn__iniciar-sesion')?.click();
    }
});
</script>

</body>
</html>
