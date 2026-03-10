<?php
session_start();
$conectar = mysqli_connect("127.0.0.1", "root", "", "app_egoitz");
$usuario = $_SESSION['usuario'];
$foto_usuario = mysqli_query($conectar, "SELECT UPPER(nombre),imagen FROM usuarios where nombre = '$usuario'");
$sacar_id_usuario = mysqli_query($conectar ,"SELECT id FROM USUARIOS WHERE nombre = '$usuario' ");
$id_usuario=mysqli_fetch_array($sacar_id_usuario);
$id = $id_usuario['id'];
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/inicio.css">
    <title>Inicio</title>
</head>

<body>

    <?php
    $foto = mysqli_fetch_array($foto_usuario);
    echo "<div>";
    echo "<div>";
    echo "<a href='../HTML/Configuracion.html'>";
    echo "<img src=" . $foto['imagen'] . ">";
    echo "</a>";
    echo "</div>";
    echo "<div>";
    echo "<p> BIENVENIDO " . "" . $foto['UPPER(nombre)'] . "</p>";
    echo "</div>";
    echo "<div>";
    echo "<a href=''>";
    echo "<img src= '../IMAGENES/mas.png'>";
    echo "</a>";
    echo "</div>";
    echo "</div>";
    ?>
    <section class="Tu_rutina">
        <h2>Tu Rutina</h2>
        <script src="../JS/Grafico.js"></script>
        <p>
            <?php
            $seleccionar_rutina_ordenada = mysqli_query($conectar, "SELECT ejercicios.nombre_ejercicio, rutina_diaria.fecha FROM rutina_diaria INNER JOIN ejercicios ON ejercicios.id = rutina_diaria.ejercicio_id WHERE rutina_diaria.usuario_id = '$id' ORDER BY rutina_diaria.fecha ASC, ejercicios.nombre_ejercicio ASC");
            $fecha_actual = '';

            while ($fila = mysqli_fetch_assoc($seleccionar_rutina_ordenada)) {
            
                echo "<p> - ".$fila['nombre_ejercicio']."</p>"." ";
                echo "<input type='checkbox' onclick='marcar(this)'> <br>";
            }
            ?>

        </p>
        <button onclick="window.location.href='agregar_rutina.php'">Subir rutina</button>
    </section>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.5.0/chart.min.js"></script>


</body>

</html>