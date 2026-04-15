<?php
// controlador/registrarApp.php (blindado: NO manda mail si ya existe + rollback + catch correcto)

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/../modelo/connectionComidApp.php";

// PHPMailer (sin Composer). Si usás Composer, reemplazá por: require_once __DIR__ . "/../vendor/autoload.php";
require_once __DIR__ . "/../vendor/PHPMailer/src/Exception.php";
require_once __DIR__ . "/../vendor/PHPMailer/src/PHPMailer.php";
require_once __DIR__ . "/../vendor/PHPMailer/src/SMTP.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;

function generarPassword(int $length = 10): string
{
    $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnpqrstuvwxyz23456789!@#$%';
    $pass = '';
    $max = strlen($chars) - 1;

    for ($i = 0; $i < $length; $i++) {
        $pass .= $chars[random_int(0, $max)];
    }

    return $pass;
}

function validarEmail(string $mail): bool
{
    return (bool) filter_var($mail, FILTER_VALIDATE_EMAIL);
}

function enviarMailCredenciales(string $toMail, string $toNombre, string $passPlano): void
{
    // Ajustá esta ruta si tu config está en otro lado
    $cfg = require __DIR__ . "/../config/mail_config.php";

    // Ajustá URL según tu entorno (http/https + dominio)
    $loginUrl = "https://comidapp.local/loginApp.php";

    $m = new PHPMailer(true);
    $m->CharSet = "UTF-8";

    $m->isSMTP();
    $m->Host       = $cfg["host"];
    $m->SMTPAuth   = true;
    $m->Username   = $cfg["username"];
    $m->Password   = $cfg["password"];
    $m->Port       = (int) $cfg["port"];

    $secure = strtolower((string)($cfg["secure"] ?? "tls"));
    if ($secure === "ssl") {
        $m->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // 465
    } else {
        $m->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // 587
    }

    // Si usás TLS/SSL interno con certificado self-signed, podés descomentar:
    /*
    $m->SMTPOptions = [
        'ssl' => [
            'verify_peer' => false,
            'verify_peer_name' => false,
            'allow_self_signed' => true,
        ],
    ];
    */

    $m->setFrom($cfg["from_email"], $cfg["from_name"]);
    $m->addAddress($toMail, $toNombre);

    $m->isHTML(true);
    $m->Subject = "Bienvenido a ComidAPP - Tus credenciales";
    $m->Body = "
        <h2>¡Cuenta creada!</h2>
        <p>Tu usuario es: <b>" . htmlspecialchars($toMail) . "</b></p>
        <p>Tu contraseña temporal es: <b>" . htmlspecialchars($passPlano) . "</b></p>
        <p>Al ingresar, el sistema te pedirá cambiar la contraseña.</p>
        <p>Ingresá aquí: <a href='{$loginUrl}'>{$loginUrl}</a></p>
    ";

    $m->AltBody =
        "Cuenta creada.\n" .
        "Usuario: {$toMail}\n" .
        "Contraseña temporal: {$passPlano}\n" .
        "Al ingresar, el sistema te pedirá cambiarla.\n" .
        "Login: {$loginUrl}\n";

    $m->send();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../loginApp.php");
    exit();
}

// Inputs
$nombre    = trim($_POST["nombre"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$mail      = trim($_POST["mail"] ?? "");

// Validaciones básicas
if ($nombre === "" || $direccion === "" || $mail === "") {
    header("Location: ../loginApp.php?reg=error");
    exit();
}

if (!validarEmail($mail)) {
    header("Location: ../loginApp.php?reg=mail");
    exit();
}

$pdo = null;

try {
    $db  = new DatabaseComidApp();
    $pdo = $db->getConnection();

    // 1) Cortar SI YA EXISTE (ANTES de generar contraseña o enviar mail)
    $stmt = $pdo->prepare("SELECT 1 FROM usuariosweb WHERE LOWER(Mail)=LOWER(?) LIMIT 1");
    $stmt->execute([$mail]);
    if ($stmt->fetchColumn()) {
        header("Location: ../loginApp.php?reg=existe");
        exit();
    }

    // 2) Generar pass temporal
    $passPlano = generarPassword(10);
    $hash      = password_hash($passPlano, PASSWORD_DEFAULT);

    // Rol cliente (ajustá si tu ID es distinto)
    $rolCliente = 3;

    // 3) Transacción: si falla el mail o la DB, rollback y NO queda nada a medias
    $pdo->beginTransaction();

    // Insert usuariosweb
    $stmt = $pdo->prepare("
        INSERT INTO usuariosweb (idRol, Direccion, Mail, Nombre, pass, DebeCambiarPass)
        VALUES (?, ?, ?, ?, ?, 1)
    ");
    $stmt->execute([$rolCliente, $direccion, $mail, $nombre, $hash]);

    $idUsuario = (int) $pdo->lastInsertId();

    // Insert cliente (ajustá campos si tu tabla tiene NOT NULL)
    $stmtCli = $pdo->prepare("
        INSERT INTO cliente (IDCli, Apellido, CICli, FormaDePago)
        VALUES (?, ?, ?, ?)
    ");
    $stmtCli->execute([$idUsuario, '', '', NULL]);

    // 4) Enviar mail (si falla => catch => rollback)
    enviarMailCredenciales($mail, $nombre, $passPlano);

    $pdo->commit();

    // Mensaje opcional
    $_SESSION["mail_generado"] = $mail;

    header("Location: ../loginApp.php?reg=ok");
    exit();

} catch (\Throwable $e) {

    if ($pdo && $pdo->inTransaction()) {
        $pdo->rollBack();
    }

    // Si hay UNIQUE en Mail y chocó por duplicado, lo tratamos como "existe"
    if ($e instanceof \PDOException && isset($e->errorInfo[1]) && (int)$e->errorInfo[1] === 1062) {
        header("Location: ../loginApp.php?reg=existe");
        exit();
    }

    header("Location: ../loginApp.php?reg=error");
    exit();
}
