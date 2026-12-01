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

$id_donador = (int)($_POST["id_donador"] ?? 0);
$nombre = trim($_POST["nombre"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$clave = $_POST["contraseña"] ?? "";

if ($id_donador <= 0 || $nombre == "") {
    $_SESSION["mensaje"] = "Verifica los datos del donador.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../admUsuarios.php");
    exit();
}

if ($correo == "") {
    $correo = null;
}

if ($clave != "") {
    $contrasena_segura = password_hash($clave, PASSWORD_DEFAULT);

    $sql = "UPDATE donadores
            SET nombre = ?, correo = ?, telefono = ?, direccion = ?, `contraseña` = ?
            WHERE id_donador = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "sssssi",
        $nombre,
        $correo,
        $telefono,
        $direccion,
        $contrasena_segura,
        $id_donador
    );
} else {
    $sql = "UPDATE donadores
            SET nombre = ?, correo = ?, telefono = ?, direccion = ?
            WHERE id_donador = ?";

    $consulta = mysqli_prepare($conexion, $sql);
    mysqli_stmt_bind_param(
        $consulta,
        "ssssi",
        $nombre,
        $correo,
        $telefono,
        $direccion,
        $id_donador
    );
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["mensaje"] = "Donador actualizado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar el donador. Revisa el correo registrado.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../admUsuarios.php");
exit();
?>
