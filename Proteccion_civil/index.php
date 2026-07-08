<?php
session_start();
require 'conexion.php';

$mensaje = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $cedula = $_POST['cedula'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM usuarios WHERE cedula = '$cedula' AND password = '$password'";
    $resultado = $conexion->query($sql);

    if ($resultado->num_rows > 0) {
        $usuario = $resultado->fetch_assoc();
        $_SESSION['id_usuario'] = $usuario['id_usuario'];
        $_SESSION['nombre_completo'] = $usuario['nombre_completo'];
        $_SESSION['rol'] = $usuario['rol'];
        
        header("Location: dashboard.php");
        exit();
    } else {
        $mensaje = "<p style='color:red; text-align:center;'>Cédula o contraseña incorrectos</p>";
    }
}

require 'views/login_view.php';
?>