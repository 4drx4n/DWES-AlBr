<?php 

require_once __DIR__ . "/../interfaces/IToJson.php";

class User implements IToJson {
    private ?int $id;
    private string $nombre;
    private string $apellidos;
    private string $password;
    private int $telefono;
    private string $email;
    private string $fecha_nacimiento;
    private string $sexo;
    
    public function __construct(?int $id,string $nombre,string $apellidos, string $password,int $telefono,string $email,string $fecha_nacimiento, string $sexo) {
        $this->id = $id;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->password = $password;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->fecha_nacimiento = $fecha_nacimiento;
        $this->sexo = $sexo;
    }

    //Getters

    public function getId (){
        return $this->id;
    }
    public function getNombre (){
        return $this->nombre;
    }

    public function getApellidos(){
        return $this->apellidos;
    }

    public function getPassword(){
        return $this->password;
    }
    
    public function getTelefono(){
        return $this->telefono;
    }
    
    public function getEmail(){
        return $this->email;
    }

    public function getFechaNacimiento(){
        return $this->fecha_nacimiento;
    }

    public function getSexo(){
        return $this->sexo;
    }


    //Setters

    public function setNombre($nombre){
        $this->nombre = $nombre; 
    }

    public function setApellidos($apellidos){
        $this->apellidos = $apellidos; 
    }

    public function setPassword($password){
        $this->password = $password; 
    }

    public function setTelefono($telefono){
        $this->telefono = $telefono; 
    }

    public function setEmail($email){
        $this->email = $email; 
    }

    public function setFechaNacimiento($fecha_nacimiento){
        $this->fecha_nacimiento = $fecha_nacimiento; 
    }

    public function setSexo($sexo){
        $this->sexo = $sexo; 
    }
    

    //Función de la interfaz IToJson

    public function toJson(): array{
    return [
        "id" => $this->id,
        "nombre" => $this->nombre,
        "apellidos" => $this->apellidos,
        "telefono" => $this->telefono,
        "email" => $this->email,
        "fecha_nacimiento" => $this->fecha_nacimiento,
        "sexo" => $this->sexo
    ];
}
}