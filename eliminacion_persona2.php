<?php
include("conecte.php");

$idpersona = $_POST['idpersona'];

$sql = "DELETE FROM persona WHERE idpersona=?";
$stmt = mysqli_prepare($conexion, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "i", $idpersona);

    if (mysqli_stmt_execute($stmt)) {
        echo "Persona eliminada correctamente";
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
<a href="eliminacion_persona.php">Volver</a> |
<a href="reporte_persona.php">Ver todas las personas</a>