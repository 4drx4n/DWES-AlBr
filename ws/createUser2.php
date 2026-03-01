<?php

require_once __DIR__ . '/QueryManager.php';
require_once __DIR__ . '/models/User.php';

header("Content-Type: application/json");

try {

    $queryManager = new QueryManager();

    $data = [
        "nombre" => trim($_POST["nombre"] ?? ""),
        "apellidos" => trim($_POST["apellidos"] ?? ""),
        "password" => trim($_POST["password"] ?? ""),
        "telefono" => (int) ($_POST["telefono"] ?? 0),
        "email" => trim($_POST["email"] ?? ""),
        "fecha_nacimiento" => trim($_POST["fecha_nacimiento"] ?? ""),
        "sexo" => trim($_POST["sexo"] ?? "")
    ];

    $created = $queryManager->insert("alumno", $data);

    if (!$created) {
        echo json_encode([
            "success" => false,
            "message" => "No se pudo crear el usuario",
            "data" => null
        ]);
        exit;
    }

    $user = new User(
        null,
        $data["nombre"],
        $data["apellidos"],
        $data["password"],
        $data["telefono"],
        $data["email"],
        $data["fecha_nacimiento"],
        $data["sexo"]
    );

    echo json_encode([
        "success" => true,
        "message" => "Usuario creado correctamente",
        "data" => $user->toJson()
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error interno del servidor",
        "data" => null
    ]);
}