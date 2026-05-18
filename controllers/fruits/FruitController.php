<?php

require BASE_PATH . "/core/Database.php";
require BASE_PATH . "/core/Validator.php";

class FruitController
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function index()
    {
        $search = $_GET['search'] ?? '';

        if ($search) {

            $fruits = $this->db->query(
                "SELECT * FROM fruits
                 WHERE name LIKE :search",
                [
                    'search' => "%{$search}%"
                ]
            )->fetchAll();

        } else {

            $fruits = $this->db->query(
                "SELECT * FROM fruits"
            )->fetchAll();
        }

        require BASE_PATH . "/views/fruits/index.view.php";
    }

    public function show()
    {
        $id = $_GET['id'];

        $fruit = $this->db->query(
            "SELECT * FROM fruits WHERE id = :id",
            ['id' => $id]
        )->fetch();

        require BASE_PATH . "/views/fruits/show.view.php";
    }

    public function create()
    {
        $errors = [];

        require BASE_PATH . "/views/fruits/create.view.php";
    }

    public function store()
    {
        $name = $_POST['name'];

        $errors = [];

        if (!Validator::string($name)) {

            $errors['name'] =
                "Name must be 2-40 characters.";
        }

        if ($errors) {

            require BASE_PATH . "/views/fruits/create.view.php";
            exit();
        }

        $this->db->query(
            "INSERT INTO fruits(name)
             VALUES(:name)",
            [
                'name' => $name
            ]
        );

        header("Location: /");
        exit();
    }

    public function edit()
    {
        $id = $_GET['id'];

        $fruit = $this->db->query(
            "SELECT * FROM fruits WHERE id = :id",
            ['id' => $id]
        )->fetch();

        $errors = [];

        require BASE_PATH . "/views/fruits/edit.view.php";
    }

    public function update()
    {
        $id = $_POST['id'];
        $name = $_POST['name'];

        $errors = [];

        if (!Validator::string($name)) {

            $errors['name'] =
                "Name must be 2-40 characters.";
        }

        if ($errors) {

            $fruit = [
                'id' => $id,
                'name' => $name
            ];

            require BASE_PATH . "/views/fruits/edit.view.php";
            exit();
        }

        $this->db->query(
            "UPDATE fruits
             SET name = :name
             WHERE id = :id",
            [
                'name' => $name,
                'id' => $id
            ]
        );

        header("Location: /");
        exit();
    }

    public function destroy()
    {
        $id = $_POST['id'];

        $this->db->query(
            "DELETE FROM fruits
             WHERE id = :id",
            [
                'id' => $id
            ]
        );

        header("Location: /");
        exit();
    }
}