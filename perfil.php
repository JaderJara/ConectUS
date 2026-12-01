<?php
include("config/conexion.php");
session_start();

if (!isset($_SESSION["rol"])) {
    header("Location: seccion.php");
    exit();
}

$rol = $_SESSION["rol"];

if ($rol == "usuario") {
    $tabla = "usuario";
    $campo_id = "id_usuario";
} elseif ($rol == "donador") {
    $tabla = "donadores";
    $campo_id = "id_donador";
} else {
    $tabla = "administrador";
    $campo_id = "id_admin";
}

$id = (int)$_SESSION[$campo_id];
$consulta = mysqli_query($conexion, "SELECT * FROM $tabla WHERE $campo_id = $id LIMIT 1");
$perfil = mysqli_fetch_assoc($consulta);

if (!$perfil) {
    header("Location: seccion.php");
    exit();
}

$nombre_completo = $perfil["nombre"] ?? "Usuario";
if ($rol == "usuario" && !empty($perfil["apellido"])) {
    $nombre_completo .= " " . $perfil["apellido"];
}

$foto_perfil = ($rol == "usuario" && !empty($perfil["foto"]))
    ? $perfil["foto"]
    : "img/escudo.png";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi perfil - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/perfil.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <div class="background-image">
        <?php include("includes/cabecera.php"); ?>

        <main class="profile-container">
            <?php include("includes/mensaje.php"); ?>

            <section class="profile-section" aria-label="Sección de perfil">
                <h2>¡Tu Perfil!</h2>

                <div class="profile-card">
                    <img
                        src="<?php echo htmlspecialchars($foto_perfil, ENT_QUOTES, "UTF-8"); ?>"
                        alt="Foto de perfil de <?php echo htmlspecialchars($nombre_completo, ENT_QUOTES, "UTF-8"); ?>"
                        class="profile-pic"
                    >

                    <div class="profile-info">
                        <h3 id="profile-name">
                            <?php echo htmlspecialchars($nombre_completo, ENT_QUOTES, "UTF-8"); ?>
                        </h3>
                        <p class="profile-role">
                            <?php echo htmlspecialchars(ucfirst($rol), ENT_QUOTES, "UTF-8"); ?>
                        </p>
                    </div>

                    <a class="edit-btn" href="forms/editarperfil.php">¡Editar Perfil!</a>
                </div>
            </section>

            <section class="info-section" aria-label="Información de la cuenta">
                <h3>Información</h3>

                <div class="info-container">
                    <div class="info-card">
                        <span class="info-label">Nombre completo:</span>
                        <p><?php echo htmlspecialchars($nombre_completo, ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="info-card">
                        <span class="info-label">Correo electrónico:</span>
                        <p><?php echo htmlspecialchars($perfil["correo"] ?? "No registrado", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="info-card">
                        <span class="info-label">Documento:</span>
                        <p><?php echo htmlspecialchars($perfil["documento"] ?? "No registrado", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="info-card">
                        <span class="info-label">Teléfono:</span>
                        <p><?php echo htmlspecialchars($perfil["telefono"] ?? "No registrado", ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <div class="info-card">
                        <span class="info-label">Tipo de cuenta:</span>
                        <p><?php echo htmlspecialchars(ucfirst($rol), ENT_QUOTES, "UTF-8"); ?></p>
                    </div>

                    <?php if ($rol != "administrador") { ?>
                        <div class="info-card">
                            <span class="info-label">Dirección:</span>
                            <p><?php echo htmlspecialchars($perfil["direccion"] ?? "No registrada", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>
                    <?php } ?>

                    <?php if ($rol == "donador") { ?>
                        <div class="info-card">
                            <span class="info-label">Ficha de donador:</span>
                            <p><?php echo htmlspecialchars($perfil["ficha_donador"] ?? "No registrada", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>
                    <?php } ?>

                    <?php if ($rol == "usuario") { ?>
                        <div class="info-card">
                            <span class="info-label">Estado:</span>
                            <p><?php echo htmlspecialchars($perfil["estado"] ?? "No registrado", ENT_QUOTES, "UTF-8"); ?></p>
                        </div>

                        <?php if (!empty($perfil["suspendido_hasta"])) { ?>
                            <div class="info-card">
                                <span class="info-label">Cuenta suspendida hasta:</span>
                                <p><?php echo htmlspecialchars($perfil["suspendido_hasta"], ENT_QUOTES, "UTF-8"); ?></p>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
            </section>

            <a class="logout-btn" href="CRUD/cerrarsesion.php">¡Cerrar Sesión!</a>
        </main>
    </div>

    <?php include("includes/pie.php"); ?>
</body>
</html>
