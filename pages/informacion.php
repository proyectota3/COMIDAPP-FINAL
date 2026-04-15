<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$rol = isset($_SESSION['rol']) ? (int)$_SESSION['rol'] : 0;
// 3 = cliente, 2 = empresa
$esCliente = ($rol === 3);
$esEmpresa = ($rol === 2);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Información | ComidAPP</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
  <link href="../styles.css" rel="stylesheet" />
</head>
<body>

<?php $basePath = '..'; require_once __DIR__ . '/../includes/navbar.php'; ?>

<main class="container py-4" style="max-width: 1050px;">
  <div class="card shadow-sm">
    <div class="card-body p-4 p-md-5">

      <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center">
          <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 me-3">
            <i class="fa-solid fa-circle-info me-1"></i> Información
          </span>
          <h2 class="mb-0">Sobre ComidAPP</h2>
        </div>

        <?php if ($esEmpresa): ?>
          <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
            <i class="fa-solid fa-store me-1"></i> Vista Empresa
          </span>
        <?php elseif ($esCliente): ?>
          <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
            <i class="fa-solid fa-user me-1"></i> Vista Usuario
          </span>
        <?php else: ?>
          <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle px-3 py-2">
            <i class="fa-solid fa-eye me-1"></i> Vista Pública
          </span>
        <?php endif; ?>
      </div>

      <p class="text-muted mb-4">
        ComidAPP es una plataforma pensada para dar visibilidad a carritos de comida rápida en Uruguay y acercar la comida
        de tu zona a un solo lugar. Actualmente trabajamos con cobertura en <strong>Uruguay</strong>.
      </p>

      <!-- BLOQUE QUE “VENDE” LA IDEA: PROBLEMÁTICA + SOLUCIÓN -->
      <div class="row g-3 mb-4">
        <div class="col-lg-6">
          <div class="border rounded-4 p-4 h-100">
            <h5 class="mb-2">
              <i class="fa-solid fa-triangle-exclamation me-2 text-danger"></i>La problemática
            </h5>
            <p class="mb-0">
              Muchas veces querés comer algo rápido y rico, pero no sabés qué hay cerca, no encontrás menús claros,
              o perdés tiempo buscando en redes y mensajes.
            </p>
          </div>
        </div>
        <div class="col-lg-6">
          <div class="border rounded-4 p-4 h-100">
            <h5 class="mb-2">
              <i class="fa-solid fa-bolt me-2 text-danger"></i>La solución
            </h5>
            <p class="mb-0">
              Con ComidAPP tenés <strong>al alcance de tu mano</strong> las oportunidades y posibilidades de elegir dónde comer,
              viendo carritos disponibles y sus propuestas en un solo lugar. Entrás, mirás, elegís y resolvés.
            </p>
          </div>
        </div>
      </div>

      <!-- CONTENIDO DIFERENCIADO POR ROL -->
      <?php if ($esCliente): ?>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-map-location-dot me-2 text-danger"></i>Para usuarios</h5>
              <ul class="mb-0">
                <li>Descubrí opciones para comer en distintos puntos de Montevideo (por el momento).</li>
                <li>Accedé a menús y propuestas en un solo lugar, sin vueltas.</li>
                <li>Elegí más rápido: menos búsqueda, más disfrute.</li>
              </ul>
            </div>
          </div>
          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-utensils me-2 text-danger"></i>Que te den ganas</h5>
              <p class="mb-0">
                Si tenés hambre y no querés perder tiempo, ComidAPP te muestra opciones claras para decidir rápido.
                Es como “ver qué pinta” en tu zona, pero ordenado y pensado para elegir bien.
              </p>
            </div>
          </div>
        </div>

      <?php elseif ($esEmpresa): ?>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-store me-2 text-danger"></i>Para empresas / carritos</h5>
              <ul class="mb-0">
                <li>Buscamos la oportunidad de mostrar carritos autorizados y potenciar su presencia.</li>
                <li>Posibilidad de tener venta web o una forma simple de difundir tu negocio mediante tecnología.</li>
                <li>Una cuota accesible y una plataforma lista para crecer con nuevas funcionalidades.</li>
              </ul>
            </div>
          </div>

          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-chart-line me-2 text-danger"></i>Más ventas, menos complicación</h5>
              <p class="mb-0">
                La idea es que el carrito pueda enfocarse en vender, y ComidAPP se encargue de darle visibilidad.
                Con mejoras graduales, el negocio puede ir sumando herramientas para vender por internet de forma simple.
              </p>
            </div>
          </div>
        </div>

      <?php else: ?>
        <div class="row g-3">
          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-users me-2 text-danger"></i>Para todos</h5>
              <p class="mb-0">
                ComidAPP conecta usuarios con carritos y emprendimientos gastronómicos. Unifica la información para que
                elegir dónde comer sea más rápido y para que los negocios tengan más visibilidad.
              </p>
            </div>
          </div>

          <div class="col-md-6">
            <div class="border rounded-4 p-4 h-100">
              <h5 class="mb-2"><i class="fa-solid fa-location-dot me-2 text-danger"></i>Montevideo (por el momento)</h5>
              <p class="mb-0">
                El proyecto inicia con cobertura en Montevideo. La idea es crecer con el tiempo, sumando más carritos,
                más zonas y nuevas funcionalidades.
              </p>
            </div>
          </div>
        </div>
      <?php endif; ?>

      <hr class="my-4">

      <div class="mt-3 p-3 rounded-4 bg-light border">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
          <span class="fw-semibold">
            <i class="fa-solid fa-award me-2 text-danger"></i>Créditos
          </span>
          <span class="text-muted">
            Rodrigo de los Santos · Agustin Acosta · Santiago De Leon · Martin Martinez · Gaston
          </span>
        </div>
      </div>

    </div>
  </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
