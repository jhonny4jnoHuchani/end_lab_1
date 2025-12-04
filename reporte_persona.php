<?php
include("conecte.php");
?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte Personas</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <center>
        <h2>REPORTE DE PERSONAS</h2>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>NOMBRE</th>
                <th>PATERNO</th>
                <th>MATERNO</th>
                <th>FECHA NAC.</th>
            </tr>
            <?php
            $sql = "SELECT * FROM persona";
            $result = mysqli_query($conexion, $sql);

            while ($row = mysqli_fetch_array($result)) {
            ?>
                <tr>
                    <td><?php echo $row['idpersona']; ?></td>
                    <td><?php echo $row['nombre']; ?></td>
                    <td><?php echo $row['paterno']; ?></td>
                    <td><?php echo $row['materno']; ?></td>
                    <td><?php echo $row['fechanacimiento']; ?></td>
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