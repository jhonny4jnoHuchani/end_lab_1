<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte Agendas</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <center>
        <h2>REPORTE DE AGENDAS</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>FECHA</th>
                <th>HORA</th>
                <th>ACTIVIDAD</th>
                <th>COMPLETADO</th>
                <th>ID PERSONA</th>
            </tr>
            <?php
            $sql = "SELECT * FROM agendacion";
            $result = mysqli_query($conexion, $sql);

            while ($row = mysqli_fetch_array($result)) {
                $completado = $row['completado'] == 1 ? 'Sí' : 'No';
            ?>
                <tr>
                    <td><?php echo $row['idagendacion']; ?></td>
                    <td><?php echo $row['fecha']; ?></td>
                    <td><?php echo $row['hora']; ?></td>
                    <td><?php echo $row['actividad']; ?></td>
                    <td><?php echo $completado; ?></td>
                    <td><?php echo $row['idpersona']; ?></td>
                </tr>
            <?php
            }

            mysqli_close($conexion);
            ?>
        </table>
        <br>
        <a href="index.php">Volver al Inicio</a>
    </center>

    <script src="js/validacion.js"></script>
</body>

</html>