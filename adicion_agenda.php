<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Agregar Agenda</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>
    <center>
        <form action="adicion_agenda2.php" method="post">
            <h2>AGREGAR AGENDA</h2>
            FECHA:<input type="date" name="fecha"><br><br>
            HORA:<input type="time" name="hora"><br><br>
            ACTIVIDAD:<textarea name="actividad" rows="3" cols="30"></textarea><br><br>
            COMPLETADO:
            <select name="completado">
                <option value="0">No</option>
                <option value="1">Sí</option>
            </select><br><br>
            ID PERSONA:<input type="number" name="idpersona"><br><br>
            <input type="submit" value="GUARDAR">

        </form>
    </center>

    <script src="js/validacion.js"></script>
</body>

</html>