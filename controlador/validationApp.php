<?php
// =====================================================
// validationApp.php (corregido / alineado con loginApp)
// - Acepta mail/pass desde el form: name="mail" y name="pass"
// - Soporta pass vieja en texto plano + pass hasheada
// - Migra automáticamente texto plano -> hash
// - Rehash automático si corresponde
// - Obliga cambio de contraseña si DebeCambiarPass = 1
// - Devuelve errores con ?log=... (coincide con el loginApp que armamos)
// =====================================================

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../modelo/connectionComidApp.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: ../loginApp.php");
    exit();
}

// 1) Tomar datos del formulario (alineado al loginApp)
$mail = trim($_POST['mail'] ?? '');   // antes: user
$pass = (string)($_POST['pass'] ?? '');

if ($mail === '' || $pass === '') {
    header("Location: ../loginApp.php?log=error");
    exit();
}

if (!filter_var($mail, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../loginApp.php?log=mail");
    exit();
}

$pdo = null;

try {
    // 2) Conexión BD
    $db  = new DatabaseComidApp();
    $pdo = $db->getConnection();

    // 3) Buscar usuario por mail (case-insensitive)
    $sql = "
        SELECT ID, idRol, Direccion, Mail, Nombre, pass, DebeCambiarPass, Activo
        FROM usuariosweb
        WHERE LOWER(Mail) = LOWER(:mail)
        LIMIT 1
    ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':mail' => $mail]);
    $u = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$u) {
        header("Location: ../loginApp.php?log=cred");
        exit();
    }

    //  Cuenta deshabilitada
    if ((int)($u['Activo'] ?? 1) !== 1) {
        header("Location: ../loginApp.php?log=disabled");
        exit();
    }

    // 4) Preparar datos
    $idUsuario       = (int)$u['ID'];
    $rol             = (int)$u['idRol'];
    $passGuardada    = (string)($u['pass'] ?? '');
    $debeCambiarPass = (int)($u['DebeCambiarPass'] ?? 0);

    $loginOK = false;

    // 5) Verificar hash (password_verify alcanza; pero mantenemos el modo mixto)
    $pareceHash =
        str_starts_with($passGuardada, '$2y$') ||
        str_starts_with($passGuardada, '$2a$') ||
        str_starts_with($passGuardada, '$argon2');

    if ($pareceHash) {
        if (password_verify($pass, $passGuardada)) {
            $loginOK = true;

            // Rehash si corresponde (usa PASSWORD_DEFAULT)
            if (password_needs_rehash($passGuardada, PASSWORD_DEFAULT)) {
                $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);
                $up = $pdo->prepare("UPDATE usuariosweb SET pass = :pass WHERE ID = :id");
                $up->execute([':pass' => $nuevoHash, ':id' => $idUsuario]);
            }
        }
    } else {
        // Texto plano (viejo)
        if (hash_equals($passGuardada, $pass)) {
            $loginOK = true;

            // Migrar a hash
            $nuevoHash = password_hash($pass, PASSWORD_DEFAULT);
            $up = $pdo->prepare("UPDATE usuariosweb SET pass = :pass WHERE ID = :id");
            $up->execute([':pass' => $nuevoHash, ':id' => $idUsuario]);
        }
    }

    // 6) Si no coincide -> error credenciales
    if (!$loginOK) {
        header("Location: ../loginApp.php?log=cred");
        exit();
    }

    // 7) Login OK -> sesión (mantengo tus claves, pero alineo 'user' con mail)
    $_SESSION['id']        = $idUsuario;
    $_SESSION['user']      = (string)$u['Mail'];
    $_SESSION['rol']       = $rol;
    $_SESSION['nombre']    = (string)($u['Nombre'] ?? '');
    $_SESSION['direccion'] = (string)($u['Direccion'] ?? '');

    // 8) Forzar cambio de contraseña si corresponde
    if ($debeCambiarPass === 1) {
        header("Location: ../pages/cambiarPassCli.php");
        exit();
    }

    //  Extra: si es empresa (rol 2), también verificamos que la empresa esté ACTIVA
    if ($rol === 2) {
        $stEmp = $pdo->prepare("SELECT Activo FROM empresa WHERE IDEmp = ? LIMIT 1");
        $stEmp->execute([$idUsuario]);
        $empActivo = $stEmp->fetchColumn();
        if ($empActivo !== false && (int)$empActivo !== 1) {
            // por seguridad cerramos sesión
            session_unset();
            session_destroy();
            header("Location: ../loginApp.php?log=disabled");
            exit();
        }
    }

    // 9) Redirección por rol (ajustá si querés)
    // if ($rol === 2) { header("Location: ../pages/misVentas.php"); exit(); }

    header("Location: ../indexApp.php");
    exit();

} catch (Exception $e) {
    header("Location: ../loginApp.php?log=error");
    exit();
}