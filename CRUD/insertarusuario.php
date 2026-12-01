<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../admUsuarios.php");
    exit();
}

$rol = $_POST["rol"] ?? "";
$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$documento = trim($_POST["documento"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$clave = $_POST["contraseña"] ?? "";

if ($nombre == "" || $documento == "" || strlen($clave) < 6) {
    $_SESSION["mensaje"] = "Completa los campos obligatorios. La contraseña debe tener al menos 6 caracteres.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if ($correo == "") {
    $correo = null;
}

$contrasena_segura = password_hash($clave, PASSWORD_DEFAULT);

if ($rol == "usuario") {
    $sql = "INSERT INTO usuario (
                nombre, apellido, documento, correo, `contraseña`, telefono, direccion
            ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "sssssss",
        $nombre,
        $apellido,
        $documento,
        $correo,
        $contrasena_segura,
        $telefono,
        $direccion
    );
} elseif ($rol == "donador") {
    $ficha_donador = "D" . strtoupper(bin2hex(random_bytes(4)));

    $sql = "INSERT INTO donadores (
                nombre, documento, `contraseña`, correo, telefono, direccion, ficha_donador
            ) VALUES (?, ?, ?, ?, ?, ?, ?)";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "sssssss",
        $nombre,
        $documento,
        $contrasena_segura,
        $correo,
        $telefono,
        $direccion,
        $ficha_donador
    );
} else {
    $_SESSION["mensaje"] = "Selecciona un tipo de cuenta válido.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Cuenta creada correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo crear la cuenta. Verifica el documento o el correo.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
