<?php
// controlador/perfilControlador.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once "../modelo/connectionComidApp.php";

$mensaje = "";
$error   = "";

// Rol desde sesión
$rolSesion = (int)($_SESSION["rol"] ?? 0);
$tipo = match ($rolSesion) {
    3 => "cliente",
    2 => "empresa",
    default => "desconocido"
};

// ID usuario logueado
$idUsuario = (int)($_SESSION["id"] ?? 0);

if ($idUsuario <= 0) {
    return [
        "tipo"    => $tipo,
        "perfil"  => null,
        "mensaje" => "",
        "error"   => "Sesión inválida. Volvé a iniciar sesión."
    ];
}

$db  = new DatabaseComidApp();
$pdo = $db->getConnection();

// --- Guardar dirección (POST) ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && ($_POST["accion"] ?? "") === "guardar_direccion") {

    $direccion = trim((string)($_POST["direccion"] ?? ""));

    $len = function_exists("mb_strlen") ? mb_strlen($direccion) : strlen($direccion);

    if ($len > 120) {
        $error = "La dirección es demasiado larga (máx 120 caracteres).";
    } else {
        try {
            $upd = $pdo->prepare("UPDATE usuariosweb SET Direccion = ? WHERE ID = ?");
            $upd->execute([$direccion, $idUsuario]);

            // Si querés, podés validar filas afectadas:
            // if ($upd->rowCount() === 0) { ... }

            $mensaje = "Dirección actualizada correctamente.";
        } catch (PDOException $e) {
            $error = "Error al actualizar la dirección.";
        }
    }
}

// --- Traer perfil actualizado ---
$sql = "SELECT ID, idRol, Direccion, Mail, Nombre
        FROM usuariosweb
        WHERE ID = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$idUsuario]);
$perfil = $stmt->fetch(PDO::FETCH_ASSOC);

if ($perfil) {
    $perfil["RolNombre"] = match ((int)$perfil["idRol"]) {
        3 => "Cliente",
        2 => "Empresa",
        1 => "Administrador",
        default => "Desconocido"
    };
}

return [
    "tipo"    => $tipo,
    "perfil"  => $perfil ?: null,
    "mensaje" => $mensaje,
    "error"   => $error,
];