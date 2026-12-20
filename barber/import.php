<?php
require 'conexion.php';
$sql = file_get_contents('database.sql');
if ($conexion->multi_query($sql)) {
    do {
        // flush results
        if ($res = $conexion->store_result()) {
            $res->free();
        }
    } while ($conexion->more_results() && $conexion->next_result());
    echo "SQL importado exitosamente.";
} else {
    echo "Error importando SQL: " . $conexion->error;
}
$conexion->close();
?>
