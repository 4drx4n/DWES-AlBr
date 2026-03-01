<?php

require_once __DIR__ . '/QueryManager.php';
require_once __DIR__ . '/models/User.php';

header("Content-Type: application/json");

try {

    $queryManager = new QueryManager();

    if (isset($_GET['id'])) {

        $id = (int) $_GET['id'];

        $userData = $queryManager->selectById("alumno", $id);

        if (!$userData) {
            echo json_encode([
                "success" => false,
                "message" => "Usuario no encontrado.",
                "data" => null
            ]);
            exit;
        }

        $user = new User(
            $userData['id'],
            $userData['nombre'],
            $userData['apellidos'],
            $userData['password'],
            (int) $userData['telefono'],
            $userData['email'],
            $userData['fecha_nacimiento'],
            $userData['sexo']
        );

        echo json_encode([
            "success" => true,
            "message" => "Usuario encontrado.",
            "data" => $user->toJson()
        ]);

        exit;
    }

    $usersData = $queryManager->selectAll("alumno");

    $users = [];

    foreach ($usersData as $userData) {

        $user = new User(
            $userData['id'],
            $userData['nombre'],
            $userData['apellidos'],
            $userData['password'],
            (int) $userData['telefono'],
            $userData['email'],
            $userData['fecha_nacimiento'],
            $userData['sexo']
        );

        $users[] = $user->toJson();
    }

    echo json_encode([
        "success" => true,
        "message" => "Lista de usuarios de la BBDD.",
        "data" => $users
    ]);

} catch (Exception $e) {

    echo json_encode([
        "success" => false,
        "message" => "Error interno del servidor.",
        "data" => null
    ]);
}