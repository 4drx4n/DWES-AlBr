<?php 

require_once __DIR__ . "/../interfaces/IToJson.php";

class User implements IToJson {
    private string $nombre;
    private string $apellido;
    private string $password;
    private int $telefono;
    private string $email;
    private string $sexo;
    
    public function __construct(string $nombre,string $apellido, string $password,int $telefono,string $email, string $sexo) {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
        $this->password = $password;
        $this->telefono = $telefono;
        $this->email = $email;
        $this->sexo = $sexo;
    }

    //Getters

    
    public function getNombre (){
        return $this->nombre;
    }

    public function getApellido(){
        return $this->apellido;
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

    public function getSexo(){
        return $this->sexo;
    }


    //Setters

    public function setNombre(){
        $this->nombre = $nombre; 
    }

    public function setApellido(){
        $this->nombre = $apellido; 
    }

    public function setPassword(){
        $this->nombre = $password; 
    }

    public function setTelefono(){
        $this->nombre = $telefono; 
    }

    public function setEmail(){
        $this->nombre = $email; 
    }

    public function setSexo(){
        $this->nombre = $sexo; 
    }
    

    //Función de la interfaz IToJson

    public function toJson() {
        return json_encode([
            "nombre" => $this->nombre,
            "apellido" => $this->apellido,
            "password" => $this->password,
            "telefono" => $this->telefono,
            "email" => $this->email,
            "sexo" => $this->sexo
        ], JSON_UNESCAPED_UNICODE);
    }
}