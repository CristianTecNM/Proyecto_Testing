<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 1. Extraer datos
    $id_barbero = intval($_GET['id_barbero'] ?? 0);

    // 2. Validaciones básicas
    if ($id_barbero <= 0) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "Falta el ID del barbero."]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    $query = "
        SELECT 
            c.id_cita,
            cl.nombre AS cliente,
            s.nombre AS servicio,
            c.fecha,
            c.hora,
            c.estado
        FROM citas c
        INNER JOIN clientes cl ON c.id_cliente = cl.id_cliente
        INNER JOIN servicios s ON c.id_servicio = s.id_servicio
        WHERE c.id_barbero = ?
        ORDER BY c.fecha ASC, c.hora ASC
    ";

    $stmt = $conexion->prepare($query);
    $stmt->bind_param("i", $id_barbero);
    $stmt->execute();
    $result = $stmt->get_result();

    $citas = [];
    while ($row = $result->fetch_assoc()) {
        $citas[] = $row;
    }
    
    $resultado = ["status" => "ok", "data" => $citas];
    
    $stmt->close();

    // 4. Retornar resultados en formato JSON
    echo json_encode($resultado);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido. Solo se acepta GET.']);
}
$conexion->close();
?>
