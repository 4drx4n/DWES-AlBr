<?php

class Connection
{
    private string $servername = "localhost";
    private string $username = "root";
    private string $password = "";
    private string $dbname = "colegio";

    public function connection_db(): PDO
    {
        try {

            $conn = new PDO(
                "mysql:host=" . $this->servername . ";dbname=" . $this->dbname . ";charset=utf8",
                $this->username,
                $this->password
            );

            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $conn;

        } catch (PDOException $e) {
            throw new Exception("Connection failed: " . $e->getMessage());
        }
    }
}