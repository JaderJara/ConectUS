<?php
include("../config/conexion.php");
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../seccion.php");
    exit();
}

$rol = $_POST["rol"] ?? "";
$documento = trim($_POST["documento"] ?? "");
$clave = $_POST["contraseña"] ?? "";

/* Relacionar cada tipo de cuenta con su tabla y su identificador. */
if ($rol == "usuario") {
    $tabla = "usuario";
    $campo_id = "id_usuario";
    $destino = "../index.php";
} elseif ($rol == "donador") {
    $tabla = "donadores";
    $campo_id = "id_donador";
    $destino = "../index.php";
} elseif ($rol == "administrador") {
    $tabla = "administrador";
    $campo_id = "id_admin";
    $destino = "../adm.php";
} else {
    $_SESSION["mensaje"] = "Selecciona un tipo de cuenta válido.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../seccion.php");
    exit();
}

if ($documento == "" || $clave == "") {
    $_SESSION["mensaje"] = "Escribe tu documento y contraseña.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../seccion.php");
    exit();
}

/* Buscar la cuenta por documento. */
$sql = "SELECT * FROM " . $tabla . " WHERE documento = ? LIMIT 1";
$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "s", $documento);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);
$cuenta = mysqli_fetch_assoc($resultado);

$ingreso_correcto = false;

if ($cuenta) {
    $clave_guardada = (string)$cuenta["contraseña"];

    /* Compatibilidad con contraseñas antiguas en texto plano. */
    if (password_verify($clave, $clave_guardada) || $clave_guardada === $clave) {
        $ingreso_correcto = true;
    }
}

if (!$ingreso_correcto) {
    $_SESSION["mensaje"] = "Documento o contraseña incorrectos.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../seccion.php");
    exit();
}

/* Comprobar el estado de la cuenta de usuario. */
if ($rol == "usuario" && $cuenta["estado"] != "activo") {
    $suspension_vencida = (
        !empty($cuenta["suspendido_hasta"]) &&
        strtotime($cuenta["suspendido_hasta"]) <= time()
    );

    if ($suspension_vencida) {
        $id_usuario = (int)$cuenta["id_usuario"];
        $reactivar = mysqli_prepare(
            $conexion,
            "UPDATE usuario
             SET estado = 'activo', suspendido_hasta = NULL, motivo_suspension = NULL
             WHERE id_usuario = ?"
        );
        mysqli_stmt_bind_param($reactivar, "i", $id_usuario);
        mysqli_stmt_execute($reactivar);
    } else {
        $_SESSION["mensaje"] = "Tu cuenta está suspendida o inactiva. Contacta al administrador.";
        $_SESSION["tipo_mensaje"] = "error";
        header("Location: ../seccion.php");
        exit();
    }
}

/* Convertir una contraseña antigua a un hash seguro al iniciar sesión. */
if (!password_verify($clave, (string)$cuenta["contraseña"])) {
    $contrasena_segura = password_hash($clave, PASSWORD_DEFAULT);
    $id_cuenta = (int)$cuenta[$campo_id];

    $actualizar = mysqli_prepare(
        $conexion,
        "UPDATE " . $tabla . " SET `contraseña` = ? WHERE " . $campo_id . " = ?"
    );
    mysqli_stmt_bind_param($actualizar, "si", $contrasena_segura, $id_cuenta);
    mysqli_stmt_execute($actualizar);
}

/* Guardar los datos básicos de la cuenta en la sesión. */
session_regenerate_id(true);
$_SESSION["rol"] = $rol;
$_SESSION["nombre"] = $cuenta["nombre"];
$_SESSION["documento"] = $cuenta["documento"];
$_SESSION[$campo_id] = $cuenta[$campo_id];
$_SESSION["mensaje"] = "Bienvenido a ConectUS, " . $cuenta["nombre"] . ".";

header("Location: " . $destino);
exit();
?>
