<?php
session_start();
$usuario = $_SESSION['usuario'];
$conectar = mysqli_connect("127.0.0.1","root","","app_egoitz");
if(!$conectar){
    echo"PERDON PERO NO SE A PODIDO CONECTAR A LA BASE DE DATOS :(";
}
$imagen = $_REQUEST['imagen'];
$altura = $_REQUEST['altura'];
$nacimiento = $_REQUEST['nacimiento'];
$genero = $_REQUEST['genero'];

$updates = [];

if (!empty($imagen)) $updates[] = "imagen='$imagen'";
if (!empty($altura)) $updates[] = "altura='$altura'";
if (!empty($nacimiento)) $updates[] = "fecha_nacimiento='$nacimiento'";
if (!empty($genero)) $updates[] = "genero='$genero'";

if (!empty($updates)) {
    $sql = "UPDATE usuarios SET " . implode(",", $updates) . " WHERE nombre='$usuario'";
    $nuevos_datos = mysqli_query($conectar, $sql);
    header("LOCATION:Inicioapp.php");
}

if(!$nuevos_datos){
    echo"PERDON PERO NO SE A PODIDO ENVIAR LOS DATOS :(";
    header("LOCATION:Inicioapp.php");
}
?>