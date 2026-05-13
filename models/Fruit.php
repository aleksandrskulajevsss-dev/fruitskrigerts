<?php

class Fruit
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function all($search = '')
    {
        $sql = "SELECT * FROM fruits";

        $params = [];

        if ($search) {
            $sql .= " WHERE name LIKE :search";
            $params['search'] = "%$search%";
        }

        $sql .= " ORDER BY id DESC";

        return $this->db
            ->query($sql, $params)
            ->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        return $this->db
            ->query(
                "SELECT * FROM fruits WHERE id = :id",
                ['id' => $id]
            )
            ->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name)
    {
        $this->db->query(
            "INSERT INTO fruits(name)
             VALUES(:name)",
            ['name' => $name]
        );
    }

    public function update($id, $name)
    {
        $this->db->query(
            "UPDATE fruits
             SET name = :name
             WHERE id = :id",
            [
                'id' => $id,
                'name' => $name
            ]
        );
    }

    public function delete($id)
    {
        $this->db->query(
            "DELETE FROM fruits
             WHERE id = :id",
            ['id' => $id]
        );
    }
}