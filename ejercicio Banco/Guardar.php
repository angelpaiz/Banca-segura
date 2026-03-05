<?php
include "conexion.php";

$nombre = htmlspecialchars($_POST['nombre'], ENT_QUOTES, 'UTF-8');
$fecha_solicitud = htmlspecialchars($_POST['fecha'], ENT_QUOTES, 'UTF-8');
$tipo_servicio = htmlspecialchars($_POST['opciones'], ENT_QUOTES, 'UTF-8');
$comentario = htmlspecialchars($_POST['mensaje'], ENT_QUOTES, 'UTF-8');

$stmt = $conexion->prepare("INSERT INTO solicitudes (nombre, fecha_solicitud, tipo_servicio, comentario) VALUES (?, ?, ?, ?)");

$stmt->bind_param("ssss", $nombre, $fecha_solicitud, $tipo_servicio, $comentario);

$stmt->execute();
$stmt->close();

echo "Solicitud guardada de forma segura";
echo "<br><a href='index.html'>Volver</a>";
echo " | <a href='Ver.php'>Ver solicitudes</a>";
?>