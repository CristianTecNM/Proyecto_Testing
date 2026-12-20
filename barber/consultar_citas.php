<?php
header('Content-Type: application/json; charset=utf-8');
require 'conexion.php';

// Consulta con JOINs para obtener los nombres en lugar de solo los IDs
$query = "
    SELECT 
        c.id_cita,
        cl.nombre AS cliente,
        b.nombre AS barbero,
        s.nombre AS servicio,
        c.fecha,
        c.hora,
        c.estado
    FROM citas c
    INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
    INNER JOIN barberos b ON c.id_barbero = b.id_barbero
    INNER JOIN servicios s ON c.id_servicio = s.id_servicio
    ORDER BY c.fecha DESC, c.hora DESC
";

$result = $conexion->query($query);
$citas = [];

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $citas[] = $row;
    }
    echo json_encode(["status" => "ok", "data" => $citas]);
} else {
    echo json_encode(["status" => "error", "mensaje" => "Error al consultar citas: " . $conexion->error]);
}

$conexion->close();
?>
