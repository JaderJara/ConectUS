<?php
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: seccion.php");
    exit();
}

include("config/conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manual de usuario - ConectUS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/app.css">
    <link rel="stylesheet" href="CSS/framework.css">
</head>
<body>
    <?php include("includes/cabecera.php"); ?>

    <main class="contenedor">
        <section class="panel">
            <h1>Manual de usuario</h1>

            <h2>1. Crear una cuenta</h2>
            <p>
                Entra a la sección de acceso y selecciona el tipo de cuenta Usuario o Donador.
                Completa el formulario con tus datos. Las cuentas de administrador se crean mediante
                el proceso inicial de configuración.
            </p>

            <h2>2. Consultar el catálogo</h2>
            <p>
                En el catálogo puedes consultar los libros registrados, buscar por título, autor,
                editorial o categoría y revisar la disponibilidad de cada ejemplar.
            </p>

            <h2>3. Reservar libros</h2>
            <p>
                Los usuarios pueden solicitar una reserva desde el catálogo o desde la sección Reservas.
                El estado de la solicitud se puede consultar en Mis reservas.
            </p>

            <h2>4. Donar libros</h2>
            <p>
                Los donadores pueden registrar los libros que desean entregar y consultar el estado
                de cada solicitud desde Mis donaciones. El administrador revisará la información
                antes de agregar el libro al catálogo.
            </p>

            <h2>5. Administración</h2>
            <p>
                El administrador puede gestionar libros, reservas, donaciones, usuarios y donadores
                desde el panel administrativo.
            </p>

            <h2>6. Perfil</h2>
            <p>
                Los usuarios registrados pueden consultar sus datos personales y actualizarlos desde
                la sección Perfil.
            </p>

            <p><a class="boton" href="index.php">Volver al inicio</a></p>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
