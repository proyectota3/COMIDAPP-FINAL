<?php
// controlador/menuControlador.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Solo empresas
if (!isset($_SESSION['rol']) || (int)$_SESSION['rol'] !== 2) {
    header("Location: ../loginApp.php");
    exit;
}

/**
 * IDEmp:
 * - Si guardás IDEmp en $_SESSION['idEmp'], lo usamos.
 * - Si no, usamos $_SESSION['id'] (algunos flujos guardan ahí el IDEmp).
 */
$idEmp = isset($_SESSION['idEmp']) ? (int)$_SESSION['idEmp'] : (int)($_SESSION['id'] ?? 0);
$idLocal = isset($_GET['idLocal']) ? (int)$_GET['idLocal'] : 0;

if ($idEmp <= 0 || $idLocal <= 0) {
    die("Datos inválidos (empresa/local).");
}

require_once '../modelo/connectionComidApp.php';
require_once '../modelo/menuModel.php';

$db = new DatabaseComidApp();
$pdo = $db->getConnection();

$menuModel = new MenuModel($pdo);

// 1) Verificar que el local pertenece a la empresa
$st = $pdo->prepare("SELECT * FROM local WHERE ID = ? AND IDEmp = ? LIMIT 1");
$st->execute([$idLocal, $idEmp]);
$local = $st->fetch(PDO::FETCH_ASSOC);

if (!$local) {
    die("No tenés permisos sobre este local.");
}

// 2) Procesar formulario (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 2.1) Actualizar líneas existentes (y opcional eliminar si la vista lo manda)
    if (!empty($_POST['linea'])) {
        foreach ($_POST['linea'] as $idLinea => $data) {
            $idLinea = (int)$idLinea;
            $precio = str_replace(',', '.', $data['precio'] ?? '0');
            $activo = isset($data['activo']) ? 1 : 0;

            // Si tu vista soporta eliminar, lo respetamos
            if (isset($data['eliminar'])) {
                $menuModel->eliminarLinea($idLinea, $idLocal);
            } else {
                $menuModel->actualizarLinea($idLinea, $idLocal, $precio, $activo);
            }
        }
    }

    // 2.2) Agregar nuevo artículo
    if (!empty($_POST['nuevo_articulo']) && !empty($_POST['nuevo_precio'])) {
        $codigoArt   = (int)$_POST['nuevo_articulo'];
        $precioNuevo = str_replace(',', '.', $_POST['nuevo_precio']);
        $menuModel->agregarArticuloAlMenu($idLocal, $codigoArt, $precioNuevo);
    }

    // 2.3) Redirigir para evitar reenvío del formulario
    header("Location: ../controlador/menuControlador.php?idLocal=" . $idLocal);
    exit;
}

// 3) Cargar datos para la vista
$menu      = $menuModel->getMenuAdminByLocal($idLocal);
$articulos = $menuModel->getArticulos();

// 4) Cargar VISTA
require_once '../pages/menuLocal.php';
