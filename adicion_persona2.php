<?php
include("conecte.php");

$nombre = $_POST['nombre'];
$paterno = $_POST['paterno'];
$materno = $_POST['materno'];
$fechanacimiento = $_POST['fechanacimiento'];

$sql = "INSERT INTO persona (nombre, paterno, materno, fechanacimiento) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssss", $nombre, $paterno, $materno, $fechanacimiento);

    if (mysqli_stmt_execute($stmt)) {
        echo "Persona agregada correctamente";
    } else {
        echo "Error: " . mysqli_error($conexion);
    }

    mysqli_stmt_close($stmt);
} else {
    echo "Error en la consulta";
}

mysqli_close($conexion);
?>
<br>
<a href="adicion_persona.php">Volver</a> |
<a href="reporte_persona.php">Ver todas las personas</a>