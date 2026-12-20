<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');


    // Validar que el usuario no exista previamente
    $stmt = $conexion->prepare("SELECT id_barbero FROM barberos WHERE usuario = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    if ($stmt->get_result()->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["status" => "error", "mensaje" => "El usuario de barbero ya existe, elija otro."]);
        exit;
    }
    $stmt->close();

    // Insertar el barbero
    $stmt = $conexion->prepare("INSERT INTO barberos (nombre, especialidad, usuario, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $especialidad, $usuario, $password);

    if ($stmt->execute()) {
        $resultado = ["status" => "ok", "mensaje" => "Barbero creado correctamente", "data" => ["id_barbero" => $conexion->insert_id]];
    } else {
        http_response_code(500);
        $resultado = ["status" => "error", "mensaje" => "Error al crear el barbero: " . $stmt->error];
    }
    $stmt->close();

    echo json_encode($resultado);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido. Solo se acepta POST.']);
}
$conexion->close();
?>