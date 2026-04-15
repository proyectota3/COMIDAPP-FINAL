<?php
//  SIEMPRE iniciar sesión antes de usar $_SESSION o llamar controladores
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ejecutar el controlador
$data = require_once "../controlador/verCompras.php";

$facturas     = $data["facturas"] ?? [];
$totalGastado = $data["totalGastado"] ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>COMIDAPP - Mis compras</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="../styles.css" rel="stylesheet">
</head>

<body>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<header class="bg-light py-4">
    <div class="container">
        <h1 class="h3 mb-0">
            <i class="fa-solid fa-receipt"></i> Mis compras
        </h1>
    </div>
</header>

<main class="container my-4">

    <?php if (isset($_GET['ok']) && $_GET['ok'] == 1): ?>
        <div class="alert alert-success">
            ¡Tu compra se registró correctamente!
        </div>
    <?php endif; ?>

    <?php if (empty($facturas)): ?>

        <div class="alert alert-info">
            Aún no tienes compras realizadas.
        </div>

    <?php else: ?>

        <div class="mb-3 text-end">
            <strong>Total gastado:</strong>
            $<?php echo number_format($totalGastado, 0, ',', '.'); ?>
        </div>

        <?php foreach ($facturas as $factura): ?>
            <div class="card mb-4 shadow-sm">

                <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Factura N° <?php echo htmlspecialchars($factura['NumFactura']); ?></strong>

                        <!--  ESTADO -->
                        <?php
                        $estado = (int)($factura['Valida'] ?? 0);
                        if ($estado === 1) {
                            echo '<span class="badge bg-success ms-2">Entregado</span>';
                        } else {
                            echo '<span class="badge bg-warning text-dark ms-2">Pendiente</span>';
                        }
                        ?>
                        <br>

                        <small>Fecha: <?php echo htmlspecialchars($factura['Fecha']); ?></small><br>
                        <small>Local: <?php echo htmlspecialchars($factura['LocalNombre']); ?></small>

                        <!--  Checkout info (si tu controlador lo trae) -->
                        <?php if (!empty($factura['FormaPago']) || isset($factura['Delivery'])): ?>
                            <div class="mt-2">
                                <?php if (!empty($factura['FormaPago'])): ?>
                                    <span class="badge bg-light text-dark me-2">
                                        Pago: <?php echo htmlspecialchars($factura['FormaPago']); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (isset($factura['Delivery'])): ?>
                                    <span class="badge bg-light text-dark">
                                        Delivery: <?php echo ((int)$factura['Delivery'] === 1) ? "Sí" : "No"; ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($factura['DireccionEntrega'])): ?>
                                    <div class="small mt-1">
                                        Dirección: <?php echo htmlspecialchars($factura['DireccionEntrega']); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                    <div class="text-end">
                        <span><strong>Total:</strong></span><br>
                        <span class="fs-5">
                            $<?php echo number_format($factura['totalFactura'], 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Artículo</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-end">Precio unitario</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (($factura['lineas'] ?? []) as $linea): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($linea['ArticuloNombre']); ?></td>
                                        <td class="text-center"><?php echo (int)$linea['Cantidad']; ?></td>
                                        <td class="text-end">
                                            $<?php echo number_format($linea['PrecioUnit'], 0, ',', '.'); ?>
                                        </td>
                                        <td class="text-end">
                                            $<?php echo number_format($linea['Subtotal'], 0, ',', '.'); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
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
