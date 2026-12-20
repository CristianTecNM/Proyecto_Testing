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

    // 2. Validaciones básicas
    if ($id_cita <= 0) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "ID de cita inválido o faltante."]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    // Validar que la cita existe y obtener su estado
    $stmt = $conexion->prepare("SELECT estado FROM citas WHERE id_cita = ?");
    $stmt->bind_param("i", $id_cita);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows === 0) {
        http_response_code(404);
        echo json_encode(["status" => "error", "mensaje" => "La cita no existe."]);
        exit;
    }

    $row = $res->fetch_assoc();
    if ($row['estado'] !== 'pendiente') {
        http_response_code(403);
        echo json_encode(["status" => "error", "mensaje" => "Solo se pueden eliminar citas con estado pendiente."]);
        exit;
    }
    $stmt->close();

    // Eliminar cita
    $stmt = $conexion->prepare("DELETE FROM citas WHERE id_cita = ?");
    $stmt->bind_param("i", $id_cita);

    if ($stmt->execute()) {
        $resultado = ["status" => "ok", "mensaje" => "Cita eliminada correctamente"];
    } else {
        http_response_code(500);
        $resultado = ["status" => "error", "mensaje" => "Error al eliminar la cita: " . $stmt->error];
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
