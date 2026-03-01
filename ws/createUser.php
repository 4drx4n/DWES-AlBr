<?php

require_once __DIR__ . "/models/User.php";

$id = trim($_GET["id"] ?? "");
$nombre = trim($_POST["nombre"] ?? "");
$apellido = trim($_POST["apellido"] ?? "");
$password = trim($_POST["password"] ?? "");
$telefono = (int)($_POST["telefono"] ?? 0);
$email = trim($_POST["email"] ?? "");
$fecha_nacimiento = $_POST["fecha_nacimiento"] ?? "";
$sexo = trim($_POST["sexo"] ?? "");

//Se crea un nuevo usuario con los parámetros que se han recibido //Del formulario mediante $POST

$user = new User($id,$nombre,$apellido,$password,$telefono,$email,$fecha_nacimiento,$sexo);

//El enunciado pide almacenar los datos en un archivo de texto sin sobrescribirlo.

$archivo = __DIR__ . "/usuarios.txt";

//PHP_EOL (End Of Line) para añadir un salto de línea.
//FILE_APPEND Para añadir contenido y no sobrescribir lo anterior.

file_put_contents($archivo, $user->toJson() . PHP_EOL, FILE_APPEND);

//En el paso 4 se debe mostrar por pantalla la información del usuario mediante toJson()

//echo $user ->toJson();