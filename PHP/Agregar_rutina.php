<?php
session_start();
$usuario = $_SESSION['usuario'];
$conectar = mysqli_connect("127.0.0.1","root","","app_egoitz");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar rutina</title>
</head>
<body>
    <form action="Agregar_rutina.php" method="post">

        <label for="Nombre_ejercicio">Nombre del ejercicio</label>
        <input type= "text" required autofocus name="ejercicio">
        <label for="series">Numero de series</label>
        <input type="number" required name="series">
        <label for="repeticiones">Numero de repeticiones</label>
        <input type="number" required name="repeticiones">
        <label for="peso">Peso</label>
        <input type="number" required name="peso"> 
        <label for="fecha">Fecha del ejercicio</label>
        <input type="date" required name="fecha"> 
        <input type="submit" value="Agregar">
    </form>
    <?php
    $ejercicio = $_REQUEST['ejercicio'];
    $series = $_REQUEST['series'];
    $repeticiones = $_REQUEST['repeticiones'];
    $peso = $_REQUEST['peso'];
    $fecha = $_REQUEST['fecha'];
    
    $id_usuario = mysqli_query($conectar,"SELECT id FROM usuarios where nombre = '$usuario'");
    $fila = mysqli_fetch_assoc($id_usuario);
    $id = $fila['id'];

    $ejercicios = mysqli_query($conectar,"INSERT INTO ejercicios (nombre_ejercicio,series,repeticiones,peso,usuario_id,entrenamiento_id) VALUES ('$ejercicio','$series','$repeticiones','$peso','$id','1') ");

    $id_ejercicio = mysqli_query($conectar,"SELECT id FROM ejercicios WHERE nombre_ejercicio ='$ejercicio'");

    $ejer = mysqli_fetch_assoc($id_ejercicio);
    $id_eje = $ejer['id'];

    $rutina = mysqli_query($conectar,"INSERT INTO rutina_diaria (usuario_id,ejercicio_id,fecha) VALUES ('$id','$id_eje','$fecha')");

    ?>
    
</body>
</html>