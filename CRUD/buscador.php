<?php
include("../config/conexion.php");

header("Content-Type: application/json; charset=utf-8");

$buscar = isset($_GET["buscar"]) ? trim($_GET["buscar"]) : "";
$texto = "%" . $buscar . "%";

$sql = "SELECT id_libro, titulo, autor, categoria, disponible, cantidad
        FROM libro
        WHERE titulo LIKE ?
           OR autor LIKE ?
           OR categoria LIKE ?
        ORDER BY titulo";

$consulta = mysqli_prepare($conexion, $sql);
mysqli_stmt_bind_param($consulta, "sss", $texto, $texto, $texto);
mysqli_stmt_execute($consulta);
$resultado = mysqli_stmt_get_result($consulta);

$libros = array();

while ($libro = mysqli_fetch_assoc($resultado)) {
    $libros[] = $libro;
}

echo json_encode($libros, JSON_UNESCAPED_UNICODE);
?>
