<?php
$conectar = mysqli_connect("127.0.0.1","root","","app_egoitz");

if(!$conectar){
    die("No se pudo conectar a la base de datos");
}

$usuario = $_REQUEST['usuario'];
$contraseña = $_REQUEST['contraseña'];


$sql = "SELECT * FROM usuarios WHERE nombre='$usuario' AND contraseña='$contraseña'";
$consultar_usuario = mysqli_query($conectar, $sql);


if(!$consultar_usuario){
    die("Error en la consulta: " . mysqli_error($conectar));
}


if(mysqli_num_rows($consultar_usuario) == 1){
    session_start();
    $_SESSION['usuario'] = $usuario;
    header("Location: Inicioapp.php");
    exit;
} else {
    echo "Usuario o contraseña incorrectos";
}
?>