<?php

require_once __DIR__ . '/QueryManager.php';

header("Content-Type: application/json");

try {

    $queryManager = new QueryManager();

    if (!isset($_GET['id'])) {
        echo json_encode([
            "success" => false,
            "message" => "ID no proporcionado.",
            "data" => null
        ]);
        exit;
    }

    $id = (int) $_GET['id'];

    $data = $queryManager->selectById("alumno", $id);

    $deleted = $queryManager->delete("alumno", $id);

    echo json_encode([
        "success" => $deleted,
        "message" => $deleted ? "Usuario eliminado." : "No se ha encontrado el usuario.",
        "data" => $data
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error interno.",
        "data" => null
    ]);
}