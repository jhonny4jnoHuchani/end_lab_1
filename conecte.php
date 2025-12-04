<?php
$host = "localhost";
$usuario = "root";
$contraseña = "root";
$basedatos = "bdagenda";

$conexion = mysqli_connect($host, $usuario, $contraseña, $basedatos);

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
