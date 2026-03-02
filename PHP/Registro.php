<<?php

$conectar = mysqli_connect("127.0.0.1","root","","app_egoitz");
if(!$conectar){
    echo"PERDON PERO NO SE A PODIDO CONECTAR A LA BASE DE DATOS :(";
}
$usuario = $_REQUEST['usuario'];
$contraseña = $_REQUEST['contraseña'];
$correo = $_REQUEST['Correo'];

$nuevo_usuario = mysqli_query($conectar,"INSERT INTO usuarios (correo,contraseña,nombre)VALUES('$correo','$contraseña','$usuario')");

if(!$nuevo_usuario){
    echo"PERDON PERO NO SE A PODIDO CREAR EL PERFIL :(";
    
}else{
    header("LOCATION:Login.php");
}



?>