<?php
// controlador/guardarVende.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//  Solo empresas (rol 2)
if (!isset($_SESSION['id'], $_SESSION['rol']) || (int)$_SESSION['rol'] !== 2) {
    header("Location: ../loginApp.php");
    exit();
}

require_once "../modelo/connectionComidApp.php";

//  Validar método
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: formulario_vende.php?error=metodo");
    exit();
}

//  Tomar y validar datos
$idLocal   = (int)($_POST['idLocal']   ?? 0);
$codigoArt = (int)($_POST['codigoArt'] ?? 0);

// Permitir coma o punto
$precioRaw = trim((string)($_POST['precio'] ?? ''));
$precioRaw = str_replace(',', '.', $precioRaw);
$precio    = is_numeric($precioRaw) ? (float)$precioRaw : -1;

if ($idLocal <= 0 || $codigoArt <= 0 || $precio < 0) {
    header("Location: formulario_vende.php?error=datos");
    exit();
}

$hoy = date('Y-m-d');

// 🔌 BD
$db  = new DatabaseComidApp();
$pdo = $db->getConnection();

try {
    //  Opcional: validar que el local pertenezca a la empresa logueada
    // Si tu sesión guarda IDEmp en idEmp, lo usamos; si no, usamos id.
    $idEmp = isset($_SESSION['idEmp']) ? (int)$_SESSION['idEmp'] : (int)$_SESSION['id'];

    $stPerm = $pdo->prepare("SELECT 1 FROM local WHERE ID = ? AND IDEmp = ? LIMIT 1");
    $stPerm->execute([$idLocal, $idEmp]);
    if (!$stPerm->fetchColumn()) {
        header("Location: formulario_vende.php?error=permiso");
        exit();
    }

    // 1) Cerrar precio anterior vigente del mismo artículo en ese local
    $sqlCerrar = "
        UPDATE vende 
        SET FechaFinPrecio = DATE_SUB(?, INTERVAL 1 DAY)
        WHERE IDLoc = ? AND CodigoArt = ? AND FechaFinPrecio IS NULL
    ";
    $stmtCerrar = $pdo->prepare($sqlCerrar);
    $stmtCerrar->execute([$hoy, $idLocal, $codigoArt]);

    // 2) Insertar nuevo precio vigente (FechaFinPrecio = NULL)
    $sqlInsert = "
        INSERT INTO vende (IDLoc, CodigoArt, Precio, FechaIniPrecio, FechaFinPrecio)
        VALUES (?, ?, ?, ?, NULL)
    ";
    $stmtInsert = $pdo->prepare($sqlInsert);
    $stmtInsert->execute([$idLocal, $codigoArt, $precio, $hoy]);

    header("Location: formulario_vende.php?ok=1");
    exit();

} catch (Exception $e) {
    header("Location: formulario_vende.php?error=bd");
    exit();
}
