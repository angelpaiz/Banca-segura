<?php include "conexion.php"; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Ver Registros de clientes</title>
</head>
<body>

<?php
$resultado = $conexion->query("SELECT nombre, fecha, tipo_servicio, comentario FROM solicitudes");

if ($resultado->num_rows > 0) {

    while ($fila = $resultado->fetch_assoc()) {

        echo "<p>";
        echo "<strong>Nombre:</strong> " . htmlspecialchars($fila['nombre'], ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<strong>Fecha:</strong> " . htmlspecialchars($fila['fecha'], ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<strong>Tipo de servicio:</strong> " . htmlspecialchars($fila['tipo_servicio'], ENT_QUOTES, 'UTF-8') . "<br>";
        echo "<strong>Comentario:</strong> " . htmlspecialchars($fila['comentario'], ENT_QUOTES, 'UTF-8');
        echo "</p><hr>";

    }

} else {

    echo "<p>No hay registros.</p>";

}
?>

<br>
<a href="index.html">Volver al formulario</a>

</body>
</html>