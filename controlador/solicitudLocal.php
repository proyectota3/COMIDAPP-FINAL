<?php
require_once __DIR__ . "/../modelo/connectionComidApp.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo empresa
if (!isset($_SESSION['id'], $_SESSION['rol']) || (int)$_SESSION['rol'] !== 2) {
    header("Location: ../loginApp.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../pages/solicitudLocal.php?e=metodo");
    exit();
}

if (!isset($_POST["solicitud_local"])) {
    header("Location: ../pages/solicitudLocal.php?e=post");
    exit();
}

// IDEmp desde sesión (mismo criterio que tus controladores)
$idEmp = isset($_SESSION['idEmp']) ? (int)$_SESSION['idEmp'] : (int)$_SESSION['id'];
if ($idEmp <= 0) {
    header("Location: ../pages/solicitudLocal.php?e=sin_empresa");
    exit();
}

$Nombre    = trim($_POST["Nombre"] ?? "");
$Direccion = trim($_POST["Direccion"] ?? "");
$Delivery  = (string)($_POST["Delivery"] ?? "0");
$Foto      = trim($_POST["Foto"] ?? "");

if ($Nombre === "" || $Direccion === "") {
    header("Location: ../pages/solicitudLocal.php?e=campos");
    exit();
}

if ($Delivery !== "0" && $Delivery !== "1") {
    header("Location: ../pages/solicitudLocal.php?e=delivery");
    exit();
}

if ($Foto === "") {
    $Foto = null;
}

try {
    $db = new DatabaseComidApp();
    $cn = $db->getConnection();
    if (!$cn) {
        throw new Exception("No se pudo conectar a la base de datos.");
    }

    // 1) Si ya existe un local igual en LOCAL -> dup
    $st = $cn->prepare("
        SELECT 1
        FROM local
        WHERE IDEmp = :idEmp
        AND (LOWER(Nombre) = LOWER(:nom) OR LOWER(Direccion) = LOWER(:dir))
        LIMIT 1
    ");
    $st->execute([
        ":idEmp" => $idEmp,
        ":nom"   => $Nombre,
        ":dir"   => $Direccion
    ]);
    if ($st->fetchColumn()) {
        header("Location: ../pages/solicitudLocal.php?dup=1");
        exit();
    }

    // 2) Si ya hay solicitud pendiente igual en SOLICITUDLOCAL -> dup
    $st2 = $cn->prepare("
        SELECT 1
        FROM solicitudlocal
        WHERE IDEmp = :idEmp
        AND Estado = 'Pendiente'
        AND (LOWER(Nombre) = LOWER(:nom) OR LOWER(Direccion) = LOWER(:dir))
        LIMIT 1
    ");
    $st2->execute([
        ":idEmp" => $idEmp,
        ":nom"   => $Nombre,
        ":dir"   => $Direccion
    ]);
    if ($st2->fetchColumn()) {
        header("Location: ../pages/solicitudLocal.php?dup=1");
        exit();
    }

    // 3) Insertar solicitud
    $ins = $cn->prepare("
        INSERT INTO solicitudlocal (IDEmp, Fecha, Estado, Nombre, Direccion, Delivery, Foto)
        VALUES (:idEmp, CURDATE(), 'Pendiente', :nom, :dir, :del, :foto)
    ");
    $ins->execute([
        ":idEmp" => $idEmp,
        ":nom"   => $Nombre,
        ":dir"   => $Direccion,
        ":del"   => (int)$Delivery,
        ":foto"  => $Foto
    ]);

    header("Location: ../pages/solicitudLocal.php?ok=1");
    exit();

} catch (Exception $e) {
    header("Location: ../pages/solicitudLocal.php?e=" . urlencode($e->getMessage()));
    exit();
}
