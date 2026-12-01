<?php
include("../config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../forms/registro.php");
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

if ($nombre == "" || $documento == "" || $correo == "" || strlen($clave) < 6) {
    $_SESSION["mensaje"] = "Completa los datos obligatorios y utiliza una contraseña de mínimo 6 caracteres.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/registro.php");
    exit();
}

if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["mensaje"] = "Escribe un correo electrónico válido.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/registro.php");
    exit();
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
    /* La tabla donadores requiere una ficha de identificación única. */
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
    $_SESSION["mensaje"] = "No se permite crear cuentas de administrador desde el registro público.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/registro.php");
    exit();
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Cuenta creada correctamente. Ya puedes iniciar sesión.";
    header("Location: ../seccion.php");
    exit();
}

$_SESSION["mensaje"] = "No se pudo crear la cuenta. Revisa que el documento o correo no estén registrados.";
$_SESSION["tipo_mensaje"] = "error";
header("Location: ../forms/registro.php");
exit();
?>
