<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Extraer datos de la Cita
    $id_cliente = intval($_POST['id_cliente'] ?? 0);
    $id_barbero = intval($_POST['id_barbero'] ?? 0);
    $id_servicio = intval($_POST['id_servicio'] ?? 0);
    $fecha = trim($_POST['fecha'] ?? '');
    $hora = trim($_POST['hora'] ?? '');


    // Validar existencia de cliente
    $stmt = $conexion->prepare("SELECT id_cliente FROM clientes WHERE id_cliente = ?");
    $stmt->bind_param("i", $id_cliente);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["status" => "error", "mensaje" => "El cliente no existe"]);
        exit;
    }
    $stmt->close();

    // No permitir doble cita para el mismo barbero
    $stmt = $conexion->prepare("SELECT id_cita FROM citas WHERE id_barbero = ?");
    $stmt->bind_param("i", $id_barbero);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        http_response_code(409);
        echo json_encode(["status" => "error", "mensaje" => "El barbero ya tiene una cita ocupada en esa fecha y hora"]);
        exit;
    }
    $stmt->close();

    // Generar clave única
    $clave_consulta = substr(str_shuffle("0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"), 0, 8);

    // Insertar la cita
    $stmt = $conexion->prepare("INSERT INTO citas (id_cliente, id_barbero, id_servicio, fecha, hora, estado, clave_consulta) VALUES (?, ?, ?, ?, ?, 'pendiente', ?)");
    $stmt->bind_param("iiisss", $id_cliente, $id_barbero, $id_servicio, $fecha, $hora, $clave_consulta);

    if ($stmt->execute()) {
        $resultado = [
            "status" => "ok",
            "mensaje" => "Cita agendada correctamente",
            "data" => [
                "id_cita" => $conexion->insert_id,
                "clave_consulta" => $clave_consulta
            ]
        ];
    } else {
        http_response_code(500);
        $resultado = ["status" => "error", "mensaje" => "Error al crear la cita: " . $stmt->error];
    }
    $stmt->close();

    // 4. Retornar resultados en formato JSON
    echo json_encode($resultado);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido. Solo se acepta POST.']);
}
$conexion->close();
?>