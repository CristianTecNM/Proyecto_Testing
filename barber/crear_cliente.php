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
    $telefono = trim($_POST['telefono'] ?? '');

    // 2. Validaciones básicas
    if (empty($nombre) || empty($telefono)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "El nombre y teléfono no pueden estar vacíos"]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    // Buscar si el cliente ya existe por teléfono
    $stmt = $conexion->prepare("SELECT id_cliente FROM clientes WHERE telefono = ?");
    $stmt->bind_param("s", $telefono);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($res->num_rows > 0) {
        // Ya existe, devolver su ID
        $row = $res->fetch_assoc();
        $resultado = ["status" => "ok", "mensaje" => "Cliente encontrado", "data" => ["id_cliente" => $row['id_cliente']]];
    } else {
        // No existe, crearlo
        $stmt_insert = $conexion->prepare("INSERT INTO clientes (nombre, telefono) VALUES (?, ?)");
        $stmt_insert->bind_param("ss", $nombre, $telefono);
        if ($stmt_insert->execute()) {
            $resultado = ["status" => "ok", "mensaje" => "Cliente creado correctamente", "data" => ["id_cliente" => $conexion->insert_id]];
        } else {
            http_response_code(500);
            $resultado = ["status" => "error", "mensaje" => "Error al crear el cliente: " . $stmt_insert->error];
        }
        $stmt_insert->close();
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
