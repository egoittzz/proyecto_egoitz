<?php
    $conectar = mysqli_connect("127.0.0.1", "root", "", "app_egoitz");
    $buscar = $_REQUEST['buscar'];
    $busqueda = mysqli_query($conectar, "SELECT nombre_ejercicio,id FROM ejercicios WHERE nombre_ejercicio LIKE '$buscar%'");
   
    while($fila = mysqli_fetch_array($busqueda)){
        echo"<p>".$fila['nombre_ejercicio']."</p>";
        echo "<a href='agregar.php?nombre=".$fila['nombre_ejercicio']."'>Agregalo</a>";

    }
?>