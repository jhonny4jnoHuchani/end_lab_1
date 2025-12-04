<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Modificar Persona</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <center>
        <form action="modificacion_persona2.php" method="post">
            <h2>MODIFICAR PERSONA</h2>
            ID PERSONA:<input type="number" name="idpersona"><br><br>
            NOMBRE:<input type="text" name="nombre"><br><br>
            APELLIDO PATERNO:<input type="text" name="paterno"><br><br>
            APELLIDO MATERNO:<input type="text" name="materno"><br><br>
            FECHA NACIMIENTO:<input type="date" name="fechanacimiento"><br><br>
            <input type="submit" value="MODIFICAR">
        </form>
    </center>

    <script src="js/validacion.js"></script>
</body>

</html>