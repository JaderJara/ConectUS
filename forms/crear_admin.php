<?php
include("../config/conexion.php");
session_start();

$consulta = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM administrador");
$fila = mysqli_fetch_assoc($consulta);
$existe_administrador = ((int)$fila["total"] > 0);
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST" && !$existe_administrador) {
    $nombre = trim($_POST["nombre"] ?? "");
    $documento = trim($_POST["documento"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $clave = $_POST["contraseña"] ?? "";

    if ($correo == "") {
        $correo = null;
    }

    if ($nombre != "" && $documento != "" && strlen($clave) >= 8) {
        $hash = password_hash($clave, PASSWORD_DEFAULT);
        $sql = "INSERT INTO administrador (nombre, documento, correo, `contraseña`, telefono)
                VALUES (?, ?, ?, ?, ?)";
        $insertar = mysqli_prepare($conexion, $sql);
        mysqli_stmt_bind_param($insertar, "sssss", $nombre, $documento, $correo, $hash, $telefono);

        if (mysqli_stmt_execute($insertar)) {
            $_SESSION["mensaje"] = "Administrador creado correctamente. Ya puedes iniciar sesión.";
            header("Location: ../seccion.php");
            exit();
        } else {
            $error = "No se pudo crear el administrador. Revisa que el documento y el correo no estén registrados.";
        }
    } else {
        $error = "Completa los datos y utiliza una contraseña de mínimo 8 caracteres.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear primer administrador - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../CSS/app.css">
</head>
<body>
    <?php include("../includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Crear primer administrador</h1>
            <p>Este formulario solo está disponible cuando todavía no existe un administrador registrado.</p>

            <?php if ($error != "") { ?>
                <div class="mensaje error"><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
            <?php } ?>

            <?php if ($existe_administrador) { ?>
                <p>Ya existe un administrador registrado. Por seguridad, este formulario está deshabilitado.</p>
            <?php } else { ?>
                <form method="POST" class="formulario">
                    <label>
                        Nombre
                        <input type="text" name="nombre" maxlength="100" required>
                    </label>

                    <label>
                        Documento
                        <input type="text" name="documento" maxlength="50" required>
                    </label>

                    <label>
                        Correo
                        <input type="email" name="correo" maxlength="100">
                    </label>

                    <label>
                        Teléfono
                        <input type="text" name="telefono" maxlength="20">
                    </label>

                    <label>
                        Contraseña (mínimo 8 caracteres)
                        <input type="password" name="contraseña" minlength="8" required>
                    </label>

                    <button class="boton" type="submit">Crear administrador</button>
                </form>
            <?php } ?>

            <p><a class="boton gris" href="../seccion.php">Volver a acceso</a></p>
        </section>
    </main>

    <?php include("../includes/pie.php"); ?>
</body>
</html>
