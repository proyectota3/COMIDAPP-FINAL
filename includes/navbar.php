<?php
// includes/navbar.php
// Navbar común SIN buscador (el buscador va solo en indexApp.php)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Base path para armar links desde / (.) o desde /pages (..)
$basePath = $basePath ?? '.';

// Carrito seguro (siempre array)
$carrito = (isset($_SESSION['carrito']) && is_array($_SESSION['carrito']))
    ? $_SESSION['carrito']
    : [];

// Total de items (sumando cantidades)
$cantidadCarrito = 0;
foreach ($carrito as $it) {
    $cantidadCarrito += (int)($it['cantidad'] ?? 1);
}
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-danger">
    <div class="container-fluid">

        <!-- LOGO -->
        <a class="navbar-brand text-white" href="<?php echo $basePath; ?>/indexApp.php">
            <i class="fa-solid fa-burger"></i> ComidAPP
        </a>

        <!-- HAMBURGUESA -->
        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">

            <!-- MENÚ IZQUIERDO -->
            <ul class="navbar-nav me-lg-auto mb-2 mb-lg-0">

                <!-- Siempre visibles -->
                <li class="nav-item">
                    <a class="nav-link text-white" href="<?php echo $basePath; ?>/pages/contacto.php">Contacto</a>
                </li>

                <!-- Cliente: Mis compras (rol = 3) -->
                <?php if (isset($_SESSION['id'], $_SESSION['rol']) && (int)$_SESSION['rol'] === 3): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo $basePath; ?>/pages/misCompras.php">
                            <i class="fa-solid fa-bag-shopping me-1"></i> Mis compras
                        </a>
                    </li>
                <?php endif; ?>

                <!-- Empresa: Mis locales + Mis ventas (rol = 2) -->
                <?php if (isset($_SESSION['id'], $_SESSION['rol']) && (int)$_SESSION['rol'] === 2): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo $basePath; ?>/pages/misLocales.php">Mis locales</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link text-white" href="<?php echo $basePath; ?>/pages/misVentas.php">
                            <i class="fa-solid fa-chart-line me-1"></i> Mis ventas
                        </a>
                    </li>
                <?php endif; ?>

            </ul>

            <!-- ZONA DERECHA -->
            <ul class="navbar-nav ms-lg-auto mt-2 mt-lg-0 align-items-lg-center">

                <!-- CARRITO (solo clientes) -->
                <?php if (isset($_SESSION['id'], $_SESSION['rol']) && (int)$_SESSION['rol'] === 3): ?>

                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle position-relative text-white" href="#"
                           id="carritoDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-cart-shopping fa-lg"></i>

                            <?php if ($cantidadCarrito > 0): ?>
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-warning text-dark">
                                    <?php echo $cantidadCarrito; ?>
                                </span>
                            <?php endif; ?>
                        </a>

                        <!-- VENTANA DEL CARRITO -->
                        <div class="dropdown-menu dropdown-menu-end p-4 shadow-lg dropdown-carrito"
                             aria-labelledby="carritoDropdown">

                            <h5 class="mb-3 text-center">
                                <i class="fa-solid fa-cart-shopping"></i> Mi carrito
                            </h5>

                            <?php if (empty($carrito)): ?>
                                <p class="text-center text-muted mb-0">El carrito está vacío.</p>
                            <?php else: ?>

                                <ul class="list-group mb-3" style="border-radius: 12px; overflow: hidden;">
                                    <?php foreach ($carrito as $idx => $item):
                                        $nombre   = htmlspecialchars($item['nombre'] ?? 'Producto');
                                        $precio   = isset($item['precio']) ? (float)$item['precio'] : 0;
                                        $cantidad = isset($item['cantidad']) ? (int)$item['cantidad'] : 1;
                                    ?>
                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong><?php echo $nombre; ?></strong><br>
                                                <small>$<?php echo $precio; ?> x <?php echo $cantidad; ?></small>
                                            </div>

                                            <a href="<?php echo $basePath; ?>/pages/verCarrito.php?eliminar=<?php echo (int)$idx; ?>" class="text-danger">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>

                                <div class="d-grid gap-2">
                                    <a href="<?php echo $basePath; ?>/pages/verCarrito.php" class="btn btn-primary">
                                        Ver carrito
                                    </a>

                                    <form action="<?php echo $basePath; ?>/controlador/finalizarCompra.php" method="POST" class="d-grid">
                                        <button type="submit" class="btn btn-success">
                                            Confirmar compra
                                        </button>
                                    </form>

                                    <a href="<?php echo $basePath; ?>/pages/verCarrito.php?vaciar=1" class="btn btn-outline-danger">
                                        Vaciar carrito
                                    </a>
                                </div>

                            <?php endif; ?>
                        </div>
                    </li>
                <?php endif; ?>

                <!-- DROPDOWN USUARIO -->
                <?php if (isset($_SESSION['id'])): ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-white d-flex align-items-center" href="#"
                           id="usuarioDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-user fa-lg me-1"></i>
                            <span>
                                <?php echo htmlspecialchars($_SESSION['nombre'] ?? ($_SESSION['user'] ?? 'Mi cuenta')); ?>
                            </span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="usuarioDropdown">
                            <li>
                                <a class="dropdown-item" href="<?php echo $basePath; ?>/pages/perfil.php">
                                    <i class="fa-solid fa-id-card me-2"></i> Perfil
                                </a>
                            </li>

                            <?php if (isset($_SESSION['rol']) && (int)$_SESSION['rol'] === 3): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo $basePath; ?>/pages/misCompras.php">
                                        <i class="fa-solid fa-bag-shopping me-2"></i> Mis compras
                                    </a>
                                </li>
                            <?php endif; ?>

                            <li>
                                <a class="dropdown-item" href="<?php echo $basePath; ?>/pages/informacion.php">
                                    <i class="fa-solid fa-circle-info me-2"></i> Información
                                </a>
                            </li>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <a class="dropdown-item text-danger" href="<?php echo $basePath; ?>/logout.php">
                                    <i class="fa-solid fa-right-from-bracket me-2"></i> Cerrar sesión
                                </a>
                            </li>
                        </ul>
                    </li>

                <?php else: ?>

                    <li class="nav-item">
                        <a class="btn btn-outline-light" href="<?php echo $basePath; ?>/loginApp.php">
                            Iniciar sesión
                        </a>
                    </li>

                <?php endif; ?>

            </ul>

        </div>
    </div>
</nav>
