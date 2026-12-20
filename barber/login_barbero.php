<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Extraer datos
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    // 2. Validaciones básicas
    if (empty($usuario) || empty($password)) {
        http_response_code(400);
        echo json_encode(["status" => "error", "mensaje" => "Faltan credenciales."]);
        exit;
    }

    // 3. Ejecutar Lógica de Negocio
    // Búsqueda simple de usuario y password 
    $stmt = $conexion->prepare("SELECT id_barbero, nombre FROM barberos WHERE usuario = ? AND password = ?");
    $stmt->bind_param("ss", $usuario, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $resultado = [
            "status" => "ok",
            "mensaje" => "Login exitoso",
            "data" => [
                "id_barbero" => $row['id_barbero'],
                "nombre" => $row['nombre']
            ]
        ];
    } else {
        http_response_code(401);
        $resultado = ["status" => "error", "mensaje" => "Usuario o contraseña incorrectos"];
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