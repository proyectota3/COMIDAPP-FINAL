<?php
/**
 * pages/misVentas.php
 * -------------------------------------------------------
 * VISTA para EMPRESA (rol 2)
 * - Muestra pedidos pendientes (Valida=0)
 * - Muestra pedidos entregados (Valida=1)
 * - Permite marcar como entregado llamando a:
 *      ../controlador/confirmarPedido.php
 */

// 0) Siempre iniciar sesión antes de usar $_SESSIO
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//  1) Seguridad: solo EMPRESA (rol = 2)
if (!isset($_SESSION['id'], $_SESSION['rol']) || (int)$_SESSION['rol'] !== 2) {
    header("Location: ../loginApp.php");
    exit();
}

//  2) Ejecutar controlador (LECTURA)
$data = require_once "../controlador/verVentas.php";

$pendientes = $data['pendientes'] ?? [];
$entregados = $data['entregados'] ?? [];

//  3) Mensajes para feedback (cuando confirmas entrega)
$ok     = $_GET['ok'] ?? null;
$error  = $_GET['error'] ?? null;

// Para debug: si confirmarPedido.php redirige con nf/loc en la url
$nf     = $_GET['nf'] ?? null;
$loc    = $_GET['loc'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMIDAPP - Mis ventas</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Tu CSS -->
    <link href="../styles.css" rel="stylesheet">
</head>

<body class="d-flex flex-column min-vh-100">

<!-- ================= NAVBAR (TU NAV TAL CUAL) ================= -->
<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<!-- ================= HEADER ================= -->
<header class="bg-light py-4">
    <div class="container">
        <h1 class="h3 mb-0">
            <i class="fa-solid fa-chart-line"></i> Mis ventas
        </h1>
        <p class="text-muted mb-0">Pedidos realizados por clientes</p>
    </div>
</header>

<!-- ================= CONTENIDO ================= -->
<main class="container my-4 flex-grow-1">

    <!--  Alertas de feedback -->
    <?php if ($ok == 1): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check me-1"></i>
            Pedido marcado como <strong>entregado</strong>.
        </div>
    <?php endif; ?>

    <?php if ($error === "datos"): ?>
        <div class="alert alert-danger">
            <i class="fa-solid fa-triangle-exclamation me-1"></i>
            Faltan datos para confirmar el pedido.
        </div>
    <?php elseif ($error === "no_update"): ?>
        <div class="alert alert-warning">
            <i class="fa-solid fa-circle-info me-1"></i>
            No se actualizó ningún pedido (capaz ya estaba entregado o no coincide).
            <?php if ($nf && $loc): ?>
                <div class="small mt-1">
                    Debug: NumFactura=<?php echo htmlspecialchars($nf); ?> | IDLoc=<?php echo htmlspecialchars($loc); ?>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <!-- ================= PENDIENTES ================= -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">
            <i class="fa-solid fa-clock"></i> Pendientes
        </h4>
        <span class="badge bg-warning text-dark">
            <?php echo count($pendientes); ?>
        </span>
    </div>

    <?php if (empty($pendientes)): ?>
        <div class="alert alert-info">No hay pedidos pendientes.</div>
    <?php else: ?>
        <?php foreach ($pendientes as $p): ?>
            <div class="card mb-3 shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Factura #<?php echo (int)$p['NumFactura']; ?></strong>
                        <span class="badge bg-warning text-dark ms-2">Pendiente</span><br>
                        <small class="text-muted">
                            Fecha: <?php echo htmlspecialchars($p['Fecha'] ?? ''); ?> |
                            Local: <?php echo htmlspecialchars($p['LocalNombre'] ?? ''); ?>
                        </small>
                    </div>
                    <div class="text-end">
                        <strong>Total</strong>
                        <div class="fs-5">
                            $<?php echo number_format((float)($p['Total'] ?? 0), 0, ',', '.'); ?>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <span class="badge bg-light text-dark me-2">
                        Pago: <?php echo htmlspecialchars($p['FormaPago'] ?? '-'); ?>
                    </span>

                    <span class="badge bg-light text-dark">
                        Delivery: <?php echo ((int)($p['Delivery'] ?? 0) === 1) ? 'Sí' : 'No'; ?>
                    </span>

                    <?php if (!empty($p['DireccionEntrega'])): ?>
                        <div class="small mt-2">
                            <strong>Dirección:</strong>
                            <?php echo htmlspecialchars($p['DireccionEntrega']); ?>
                        </div>
                    <?php endif; ?>

                    <!--   Cliente -->
                    <?php if (!empty($p['ClienteNombre']) || !empty($p['ClienteMail'])): ?>
                        <div class="small mt-2">
                            <strong>Cliente:</strong>
                            <?php echo htmlspecialchars($p['ClienteNombre'] ?? '-'); ?>
                            <?php if (!empty($p['ClienteMail'])): ?>
                                <span class="text-muted">
                                    (<?php echo htmlspecialchars($p['ClienteMail']); ?>)
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <!--  Botón que llama al UPDATE (confirmarPedido.php) -->
                    <form action="../controlador/confirmarPedido.php" method="POST" class="text-end mt-3">
                        <input type="hidden" name="NumFactura" value="<?php echo (int)$p['NumFactura']; ?>">
                        <input type="hidden" name="IDLoc" value="<?php echo (int)$p['IDLoc']; ?>">
                        <button class="btn btn-success">
                            <i class="fa-solid fa-check"></i> Marcar como entregado
                        </button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

    <hr class="my-4">

    <!-- ================= ENTREGADOS ================= -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="m-0">
            <i class="fa-solid fa-circle-check"></i> Entregados
        </h4>
        <span class="badge bg-success">
            <?php echo count($entregados); ?>
        </span>
    </div>

    <?php if (empty($entregados)): ?>
        <div class="alert alert-secondary">Aún no hay pedidos entregados.</div>
    <?php else: ?>
        <?php foreach ($entregados as $p): ?>
            <div class="card mb-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Factura #<?php echo (int)$p['NumFactura']; ?></strong>
                        <span class="badge bg-success ms-2">Entregado</span><br>
                        <small class="text-muted">
                            <?php echo htmlspecialchars($p['Fecha'] ?? ''); ?> |
                            <?php echo htmlspecialchars($p['LocalNombre'] ?? ''); ?>
                        </small>

                        <!--  NUEVO: Cliente -->
                        <?php if (!empty($p['ClienteNombre']) || !empty($p['ClienteMail'])): ?>
                            <div class="small mt-1">
                                <strong>Cliente:</strong>
                                <?php echo htmlspecialchars($p['ClienteNombre'] ?? '-'); ?>
                                <?php if (!empty($p['ClienteMail'])): ?>
                                    <span class="text-muted">
                                        (<?php echo htmlspecialchars($p['ClienteMail']); ?>)
                                    </span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="fw-bold">
                        $<?php echo number_format((float)($p['Total'] ?? 0), 0, ',', '.'); ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</main>

<footer class="footer bg-danger text-center text-white py-3">
    <div class="container">
        <p class="mb-0">© 2024 ComidApp. Derechos Reservados, Uruguay.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
