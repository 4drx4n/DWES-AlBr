<?php

require_once __DIR__ . '/QueryManager.php';

header("Content-Type: application/json");

try {

    if (!isset($_GET['id'])) {
        echo json_encode([
            "success" => false,
            "message" => "ID no proporcionado",
            "data" => null
        ],JSON_PRETTY_PRINT);
        exit;
    }

    $id = (int) $_GET['id'];

    $data = array_filter([
        "nombre" => $_POST["nombre"] ?? null,
        "apellidos" => $_POST["apellidos"] ?? null,
        "password" => $_POST["password"] ?? null,
        "telefono" => $_POST["telefono"] ?? null,
        "email" => $_POST["email"] ?? null,
        "fecha_nacimiento" => $_POST["fecha_nacimiento"] ?? null,
        "sexo" => $_POST["sexo"] ?? null
    ], fn($value) => $value !== null);

    $queryManager = new QueryManager();

    $updated = $queryManager->update("alumno", $id, $data);

    echo json_encode([
        "success" => $updated,
        "message" => $updated ? "Usuario actualizado" : "No se pudo actualizar",
        "data" => $data
    ],JSON_PRETTY_PRINT);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error interno",
        "data" => null
    ],JSON_PRETTY_PRINT);
}