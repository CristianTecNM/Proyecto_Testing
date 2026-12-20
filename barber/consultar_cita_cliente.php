<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 1. Extraer datos
    $clave = trim($_GET['clave_consulta'] ?? '');

    // 2. Validaciones básicas
    if (empty($clave)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "Debe proporcionar una clave de consulta."]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    $query = "
        SELECT 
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
        WHERE c.clave_consulta = ?
    ";

    $stmt = $conexion->prepare($query);
    $stmt->bind_param("s", $clave);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $resultado = ["status" => "ok", "data" => $result->fetch_assoc()];
    } else {
        http_response_code(404);
        $resultado = ["status" => "error", "mensaje" => "No se encontró ninguna cita con esa clave."];
    }
    $stmt->close();

    // 4. Retornar resultados en formato JSON
    echo json_encode($resultado);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido. Solo se acepta GET.']);
}
$conexion->close();
?>
