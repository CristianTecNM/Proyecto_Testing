<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Extraer datos
    $nombre = trim($_POST['nombre'] ?? '');
    $precio = floatval($_POST['precio'] ?? 0);

    // 2. Validaciones básicas
    if (empty($nombre)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "El nombre es obligatorio"]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    $stmt = $conexion->prepare("INSERT INTO servicios (nombre, precio) VALUES (?, ?)");
    $stmt->bind_param("sd", $nombre, $precio);

    if ($stmt->execute()) {
        $resultado = ["status" => "ok", "mensaje" => "Servicio creado correctamente", "data" => ["id_servicio" => $conexion->insert_id]];
    } else {
        http_response_code(500);
        $resultado = ["status" => "error", "mensaje" => "Error al crear el servicio: " . $stmt->error];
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