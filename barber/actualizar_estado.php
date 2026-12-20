<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Extraer datos
    $id_cita = intval($_POST['id_cita'] ?? 0);
    $estado = trim($_POST['estado'] ?? '');

    // 2. Validaciones básicas
    $estados_permitidos = ['pendiente', 'completada', 'cancelada'];
    if ($id_cita <= 0 || empty($estado) || !in_array($estado, $estados_permitidos)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "Datos inválidos o estado no permitido."]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    // Validar que la cita existe
    $stmt = $conexion->prepare("SELECT id_cita FROM citas WHERE id_cita = ?");
    $stmt->bind_param("i", $id_cita);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["status" => "error", "mensaje" => "La cita no existe."]);
        exit;
    }
    $stmt->close();

    // Actualizar estado de la cita
    $stmt = $conexion->prepare("UPDATE citas SET estado = ? WHERE id_cita = ?");
    $stmt->bind_param("si", $estado, $id_cita);

    if ($stmt->execute()) {
        $resultado = ["status" => "ok", "mensaje" => "Estado de la cita actualizado correctamente"];
    } else {
        http_response_code(500);
        $resultado = ["status" => "error", "mensaje" => "Error al actualizar la cita: " . $stmt->error];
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
