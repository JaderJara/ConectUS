<?php
include("../config/conexion.php");
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: ../seccion.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: ../perfil.php");
    exit();
}

$rol = $_SESSION["rol"];
$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$correo = trim($_POST["correo"] ?? "");
$telefono = trim($_POST["telefono"] ?? "");
$direccion = trim($_POST["direccion"] ?? "");
$clave = $_POST["contraseña"] ?? "";

if ($nombre == "") {
    $_SESSION["mensaje"] = "El nombre es obligatorio.";
    $_SESSION["tipo_mensaje"] = "error";
    header("Location: ../forms/editarperfil.php");
    exit();
}

if ($correo == "") {
    $correo = null;
}

$contrasena_segura = "";
if ($clave != "") {
    if (strlen($clave) < 6) {
        $_SESSION["mensaje"] = "La contraseña debe tener al menos 6 caracteres.";
        $_SESSION["tipo_mensaje"] = "error";
        header("Location: ../forms/editarperfil.php");
        exit();
    }

    $contrasena_segura = password_hash($clave, PASSWORD_DEFAULT);
}

/* Obtener y validar la foto nueva, solo para el perfil de usuario. */
$foto = "";
if (
    $rol == "usuario" &&
    isset($_FILES["foto"]) &&
    $_FILES["foto"]["error"] == UPLOAD_ERR_OK
) {
    $tipo = mime_content_type($_FILES["foto"]["tmp_name"]);
    $extensiones = array(
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    );

    if (isset($extensiones[$tipo]) && $_FILES["foto"]["size"] <= 5 * 1024 * 1024) {
        if (!is_dir("../uploads/perfiles")) {
            mkdir("../uploads/perfiles", 0755, true);
        }

        $nombre_archivo = bin2hex(random_bytes(12)) . "." . $extensiones[$tipo];
        $ruta_destino = "../uploads/perfiles/" . $nombre_archivo;

        if (move_uploaded_file($_FILES["foto"]["tmp_name"], $ruta_destino)) {
            $foto = "uploads/perfiles/" . $nombre_archivo;
        }
    } else {
        $_SESSION["mensaje"] = "La foto debe ser JPG, PNG o WEBP y no superar 5 MB.";
        $_SESSION["tipo_mensaje"] = "error";
        header("Location: ../forms/editarperfil.php");
        exit();
    }
}

if ($rol == "usuario") {
    $id = (int)$_SESSION["id_usuario"];

    if ($contrasena_segura != "" && $foto != "") {
        $sql = "UPDATE usuario
                SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?,
                    `contraseña` = ?, foto = ?
                WHERE id_usuario = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "sssssssi",
            $nombre,
            $apellido,
            $correo,
            $telefono,
            $direccion,
            $contrasena_segura,
            $foto,
            $id
        );
    } elseif ($contrasena_segura != "") {
        $sql = "UPDATE usuario
                SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?, `contraseña` = ?
                WHERE id_usuario = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "ssssssi",
            $nombre,
            $apellido,
            $correo,
            $telefono,
            $direccion,
            $contrasena_segura,
            $id
        );
    } elseif ($foto != "") {
        $sql = "UPDATE usuario
                SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?, foto = ?
                WHERE id_usuario = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "ssssssi",
            $nombre,
            $apellido,
            $correo,
            $telefono,
            $direccion,
            $foto,
            $id
        );
    } else {
        $sql = "UPDATE usuario
                SET nombre = ?, apellido = ?, correo = ?, telefono = ?, direccion = ?
                WHERE id_usuario = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "sssssi",
            $nombre,
            $apellido,
            $correo,
            $telefono,
            $direccion,
            $id
        );
    }
} elseif ($rol == "donador") {
    $id = (int)$_SESSION["id_donador"];

    if ($contrasena_segura != "") {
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
            $id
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
            $id
        );
    }
} elseif ($rol == "administrador") {
    $id = (int)$_SESSION["id_admin"];

    if ($contrasena_segura != "") {
        $sql = "UPDATE administrador
                SET nombre = ?, correo = ?, telefono = ?, `contraseña` = ?
                WHERE id_admin = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "ssssi",
            $nombre,
            $correo,
            $telefono,
            $contrasena_segura,
            $id
        );
    } else {
        $sql = "UPDATE administrador
                SET nombre = ?, correo = ?, telefono = ?
                WHERE id_admin = ?";
        $consulta = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param(
            $consulta,
            "sssi",
            $nombre,
            $correo,
            $telefono,
            $id
        );
    }
} else {
    header("Location: ../seccion.php");
    exit();
}

if (mysqli_stmt_execute($consulta)) {
    $_SESSION["nombre"] = $nombre;
    $_SESSION["mensaje"] = "Perfil actualizado correctamente.";
} else {
    $_SESSION["mensaje"] = "No se pudo actualizar el perfil. Revisa el correo registrado.";
    $_SESSION["tipo_mensaje"] = "error";
}

header("Location: ../perfil.php");
exit();
?>
