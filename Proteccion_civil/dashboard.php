<?php
session_start();
require 'conexion.php';

if (!isset($_SESSION['id_usuario'])) {
    header("Location: index.php");
    exit();
}

$id_usuario = $_SESSION['id_usuario'];
$nombre_completo = $_SESSION['nombre_completo'];
$rol = $_SESSION['rol'];

if (isset($_POST['solicitar'])) {
    $fecha = date('Y-m-d');
    $conexion->query("INSERT INTO constancias_trabajo (id_usuario, fecha_solicitud, estado) VALUES ('$id_usuario', '$fecha', 'Pendiente')");
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['eliminar'])) {
    $id_constancia = $_GET['eliminar'];
    $conexion->query("DELETE FROM constancias_trabajo WHERE id_constancia = '$id_constancia'");
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['aprobar']) && $rol == 'RRHH') {
    $id_constancia = $_GET['aprobar'];
    $conexion->query("UPDATE constancias_trabajo SET estado = 'Aprobada' WHERE id_constancia = '$id_constancia'");
    header("Location: dashboard.php");
    exit();
}

if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$sql = "SELECT * FROM constancias_trabajo WHERE id_usuario = '$id_usuario'";
$resultado = $conexion->query($sql);
$constancias = [];

while ($fila = $resultado->fetch_assoc()) {
    $constancias[] = $fila;
}

require 'views/dashboard_view.php';
?>
