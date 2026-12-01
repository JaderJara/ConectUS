<?php
session_start();

if (!isset($_SESSION['rol'])) {
    header("Location: seccion.php");
    exit();
}

include("config/conexion.php");

if (!isset($_SESSION["rol"]) || $_SESSION["rol"] != "administrador") {
    header("Location: seccion.php");
    exit();
}

$usuarios = mysqli_query($conexion, "SELECT * FROM usuario ORDER BY id_usuario DESC");
$donadores = mysqli_query($conexion, "SELECT * FROM donadores ORDER BY id_donador DESC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrar usuarios - ConectUS</title>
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

            <h1>Administración de usuarios y donadores</h1>
            <p>En este módulo puedes crear, editar, suspender, reactivar e inactivar cuentas.</p>
            <p><a class="boton" href="forms/crearusuario.php">Crear cuenta</a></p>

            <h2>Usuarios</h2>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Documento</th>
                            <th>Contacto</th>
                            <th>Estado</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($usuarios) == 0) { ?>
                            <tr><td colspan="5">No hay usuarios registrados.</td></tr>
                        <?php } ?>

                        <?php while ($usuario = mysqli_fetch_assoc($usuarios)) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($usuario["nombre"] . " " . $usuario["apellido"], ENT_QUOTES, "UTF-8"); ?>
                                </td>
                                <td><?php echo htmlspecialchars($usuario["documento"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($usuario["correo"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <?php echo htmlspecialchars($usuario["telefono"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <?php echo htmlspecialchars($usuario["direccion"], ENT_QUOTES, "UTF-8"); ?>
                                </td>
                                <td>
                                    <?php echo htmlspecialchars($usuario["estado"], ENT_QUOTES, "UTF-8"); ?><br>
                                    <?php if (!empty($usuario["suspendido_hasta"])) { ?>
                                        Hasta: <?php echo htmlspecialchars($usuario["suspendido_hasta"], ENT_QUOTES, "UTF-8"); ?>
                                    <?php } ?>
                                </td>
                                <td>
                                    <div class="acciones">
                                        <a class="boton" href="forms/editarusuario.php?id_usuario=<?php echo (int)$usuario["id_usuario"]; ?>">Editar</a>

                                        <form action="CRUD/suspender.php" method="POST">
                                            <input type="hidden" name="id_usuario" value="<?php echo (int)$usuario["id_usuario"]; ?>">
                                            <input type="number" name="dias" min="1" max="365" value="7" aria-label="Días de suspensión" style="width: 85px;">
                                            <input type="text" name="motivo" placeholder="Motivo" aria-label="Motivo" style="width: 130px;">
                                            <button class="boton rojo" type="submit" name="accion" value="suspender">Suspender</button>
                                            <button class="boton verde" type="submit" name="accion" value="reactivar">Reactivar</button>
                                            <button class="boton gris" type="submit" name="accion" value="inactivar">Inactivar</button>
                                        </form>

                                        <form action="CRUD/eliminarusuario.php" method="POST" onsubmit="return confirm('¿Eliminar esta cuenta de usuario?');">
                                            <input type="hidden" name="id_usuario" value="<?php echo (int)$usuario["id_usuario"]; ?>">
                                            <button class="boton rojo" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <h2 class="mt">Donadores</h2>
            <div class="tabla-contenedor">
                <table>
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Documento</th>
                            <th>Ficha</th>
                            <th>Correo</th>
                            <th>Teléfono</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($donadores) == 0) { ?>
                            <tr><td colspan="7">No hay donadores registrados.</td></tr>
                        <?php } ?>

                        <?php while ($donador = mysqli_fetch_assoc($donadores)) { ?>
                            <tr>
                                <td><?php echo htmlspecialchars($donador["nombre"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donador["documento"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donador["ficha_donador"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donador["correo"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donador["telefono"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo htmlspecialchars($donador["direccion"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td>
                                    <div class="acciones">
                                        <a class="boton" href="forms/editardonador.php?id_donador=<?php echo (int)$donador["id_donador"]; ?>">Editar</a>

                                        <form action="CRUD/eliminardonador.php" method="POST" onsubmit="return confirm('¿Eliminar este donador?');">
                                            <input type="hidden" name="id_donador" value="<?php echo (int)$donador["id_donador"]; ?>">
                                            <button class="boton rojo" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <?php include("includes/pie.php"); ?>
</body>
</html>
