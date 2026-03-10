<?php
session_start();
$usuario = $_SESSION['usuario'];
$conectar = mysqli_connect("127.0.0.1", "root", "", "app_egoitz");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar rutina</title>
</head>

<body>
    <form action="buscar.php" method="post">
        <label for="buscar">Buscar ejercicio</label>
        <input type="text" name="buscar"><br>
        <input type="submit" value="Buscar">
    </form>
</body>

</html>