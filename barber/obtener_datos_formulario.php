<?php
// Permitir peticiones desde cualquier origen (CORS)
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');

require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // 1. Extraer datos (En este caso no hay datos de entrada obligatorios)

    // 2. Validaciones básicas (No aplican aquí)

    // 3. Ejecutar Lógica de Negocio
    $response = [
        "status" => "ok",
        "data" => [
            "clientes" => [],
            "barberos" => [],
            "servicios" => []
        ]
    ];

    // Obtener clientes
    $res_clientes = $conexion->query("SELECT id_cliente, nombre FROM clientes ORDER BY nombre ASC");
    if ($res_clientes) {
        while ($row = $res_clientes->fetch_assoc()) {
            $response['data']['clientes'][] = $row;
        }
    }

    // Obtener barberos
    $res_barberos = $conexion->query("SELECT id_barbero, nombre FROM barberos ORDER BY nombre ASC");
    if ($res_barberos) {
        while ($row = $res_barberos->fetch_assoc()) {
            $response['data']['barberos'][] = $row;
        }
    }

    // Obtener servicios
    $res_servicios = $conexion->query("SELECT id_servicio, nombre, precio FROM servicios ORDER BY nombre ASC");
    if ($res_servicios) {
        while ($row = $res_servicios->fetch_assoc()) {
            $response['data']['servicios'][] = $row;
        }
    }

    // 4. Retornar resultados en formato JSON
    echo json_encode($response);

} else {
    http_response_code(405);
    echo json_encode(['error' => 'Metodo no permitido. Solo se acepta GET.']);
}
$conexion->close();
?>
