<?php

require_once __DIR__ . '/Connection.php';

class QueryManager {

    private $pdo;

    public function __construct(){
        $this->pdo = (new Connection())->connection_db();
    }

    public function insert (string $table, array $data):bool{
        $columns = implode(", ",array_keys($data));
        $markers = ":".implode(", :", array_keys($data));
        $query = "INSERT INTO $table ($columns) VALUES ($markers)";

        $insert = $this->pdo->prepare($query);
        $insert->execute($this->bindParams($data));

        return $insert->rowCount() > 0;
    }

    public function selectAll(string $table):array{
        $query = "SELECT * FROM $table";

        $selection = $this->pdo->prepare($query);
        $selection->execute();

        return $selection->fetchAll(PDO::FETCH_ASSOC);
    }

    public function selectById(string $table, int $id): ?array{
    $query = "SELECT * FROM $table WHERE id = :id";
    $selection = $this->pdo->prepare($query);

    $selection->execute([
        ":id" => $id
    ]);

    $result = $selection->fetch(PDO::FETCH_ASSOC);

    return $result ?: null;
}

    public function update(string $table, int $id,array $data):bool{
        $fields = [];

        if (empty($data)) {
            return false;
        }

        foreach($data as $key => $value){
            $fields[] = "$key = :$key";
        }

        $fieldsString = implode(", ", $fields);
        $query = "UPDATE $table SET $fieldsString WHERE id = :id";
        $update = $this->pdo->prepare($query);

        $params = $this->bindParams($data);
        $params[":id"] = $id;

        $update->execute($params);

        return $update->rowCount() > 0;
    }

    public function delete(string $table, int $id):bool{
        $query = "DELETE FROM $table WHERE id = :id";

        $deleted = $this->pdo->prepare($query);
        $deleted->execute([
            ":id" => $id
        ]);

        return $deleted->rowCount() > 0;
    }

    private function bindParams(array $data):array{

        $paramsBinded = [];

        foreach($data as $key => $value){
            $paramsBinded[":$key"] = $value;
        }

        return $paramsBinded;
    }
}