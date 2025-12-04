<?php
include("conecte.php");

$idpersona = $_POST['idpersona'];
$nombre = $_POST['nombre'];
$paterno = $_POST['paterno'];
$materno = $_POST['materno'];
$fechanacimiento = $_POST['fechanacimiento'];

$sql = "UPDATE persona SET nombre=?, paterno=?, materno=?, fechanacimiento=? WHERE idpersona=?";
$stmt = mysqli_prepare($conexion, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "ssssi", $nombre, $paterno, $materno, $fechanacimiento, $idpersona);

    if (mysqli_stmt_execute($stmt)) {
        echo "Persona modificada correctamente";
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
<a href="modificacion_persona.php">Volver</a> |
<a href="reporte_persona.php">Ver todas las personas</a>