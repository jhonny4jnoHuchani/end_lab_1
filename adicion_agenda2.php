<?php
include("conecte.php");

$fecha = $_POST['fecha'];
$hora = $_POST['hora'];
$actividad = $_POST['actividad'];
$completado = $_POST['completado'];
$idpersona = $_POST['idpersona'];

$sql = "INSERT INTO agendacion (fecha, hora, actividad, completado, idpersona) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conexion, $sql);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, "sssii", $fecha, $hora, $actividad, $completado, $idpersona);

    if (mysqli_stmt_execute($stmt)) {
        echo "Agenda agregada correctamente";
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
<a href="adicion_agenda.php">Volver</a> |
<a href="reporte_agenda.php">Ver todas las agendas</a>