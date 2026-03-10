<?php
session_start();
$usuario = $_SESSION['usuario'];

$nombre = $_GET['nombre'];
 

$conectar = mysqli_connect("127.0.0.1", "root", "", "app_egoitz");







/////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
$sacar_id_usuario = mysqli_query($conectar ,"SELECT id FROM USUARIOS WHERE nombre = '$usuario' ");
$id_usuario=mysqli_fetch_array($sacar_id_usuario);
$id = $id_usuario['id'];

$agregar = mysqli_query($conectar, "SELECT id from ejercicios where nombre_ejercicio = '$nombre'");
$id_del_ejercicio = mysqli_fetch_array($agregar);
$id_ejer = $id_del_ejercicio['id'];

$insertar = mysqli_query($conectar, "INSERT INTO rutina_diaria (usuario_id,ejercicio_id,fecha) VALUES ('$id','$id_ejer',SYSDATE()) ");

header("LOCATION:Agregar_rutina.php");

?>