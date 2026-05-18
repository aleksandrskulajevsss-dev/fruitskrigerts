<?php

class Database
{
    private $connection;
    private $statement;

    public function __construct()
    {
        $this->connection = new PDO(
            "mysql:host=localhost;dbname=fruits",
            "root",
            ""
        );

        $this->connection->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );
    }

    public function query($sql, $params = [])
    {
        $this->statement = $this->connection->prepare($sql);
        $this->statement->execute($params);

        return $this->statement;
    }
}