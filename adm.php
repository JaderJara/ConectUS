<?php
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: seccion.php");
    exit();
}

include("config/conexion.php");


$consulta_usuarios = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM usuario");
$consulta_donadores = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM donadores");
$consulta_libros = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM libro");
$consulta_reservas = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM reservas");
$consulta_donaciones = mysqli_query($conexion, "SELECT COUNT(*) AS total FROM donacion_libro WHERE estado_inspeccion = 'Pendiente'");

$total_usuarios = mysqli_fetch_assoc($consulta_usuarios)["total"];
$total_donadores = mysqli_fetch_assoc($consulta_donadores)["total"];
$total_libros = mysqli_fetch_assoc($consulta_libros)["total"];
$total_reservas = mysqli_fetch_assoc($consulta_reservas)["total"];
$total_donaciones = mysqli_fetch_assoc($consulta_donaciones)["total"];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel administrativo - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/adm.css">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <?php include("includes/mensaje.php"); ?>

            <h1>Panel de administración</h1>
            <p>
                Bienvenido, <?php echo htmlspecialchars($_SESSION["nombre"], ENT_QUOTES, "UTF-8"); ?>.
                Desde aquí puedes administrar los módulos principales de ConectUS.
            </p>

            <div class="tarjetas">
                <article class="tarjeta">
                    <h2><?php echo (int)$total_usuarios; ?></h2>
                    <p>Usuarios registrados</p>
                </article>

                <article class="tarjeta">
                    <h2><?php echo (int)$total_donadores; ?></h2>
                    <p>Donadores registrados</p>
                </article>

                <article class="tarjeta">
                    <h2><?php echo (int)$total_libros; ?></h2>
                    <p>Libros en el catálogo</p>
                </article>
                <article class="tarjeta">
                    <h2><?php echo (int)$total_reservas; ?></h2>
                    <p>Reservas registradas</p>
                </article>

                <article class="tarjeta">
                    <h2><?php echo (int)$total_donaciones; ?></h2>
                    <p>Donaciones pendientes</p>
                </article>
            </div>
        </section>

        <section class="tarjetas">
            <a class="tarjeta" href="admLibros.php">
                <h2>Administrar libros</h2>
                <p>Agregar, editar, buscar y eliminar libros del catálogo.</p>
            </a>

            <a class="tarjeta" href="admReservas.php">
                <h2>Administrar reservas</h2>
                <p>Revisar solicitudes, registrar entregas y confirmar devoluciones.</p>
            </a>

            <a class="tarjeta" href="admDonaciones.php">
                <h2>Administrar donaciones</h2>
                <p>Revisar las solicitudes y aprobar o rechazar los libros donados.</p>
            </a>

            <a class="tarjeta" href="admUsuarios.php">
                <h2>Administrar usuarios y donadores</h2>
                <p>Consultar, editar, suspender, reactivar y eliminar cuentas.</p>
            </a>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
