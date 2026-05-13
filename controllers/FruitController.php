<?php

class FruitController
{
    private $fruitModel;

    public function __construct()
    {
        $this->fruitModel = new Fruit();
    }

    public function index()
    {
        $search = $_GET['search'] ?? '';

        $fruits = $this->fruitModel->all($search);

        require 'views/fruits/index.php';
    }

    public function show()
    {
        $id = $_GET['id'] ?? null;

        if (!Validator::number($id)) {
            require 'views/fruits/404.php';
            return;
        }

        $fruit = $this->fruitModel->find($id);

        if (!$fruit) {
            require 'views/fruits/404.php';
            return;
        }

        require 'views/fruits/show.php';
    }

    public function create()
    {
        $errors = [];
        $name = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = $_POST['name'] ?? '';

            if (!Validator::string($name, 2, 40)) {
                $errors['name'] =
                    'Nosaukumam jābūt no 2 līdz 40 simboliem.';
            }

            if (empty($errors)) {

                $this->fruitModel->create($name);

                header('Location: /');
                exit;
            }
        }

        require 'views/fruits/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!Validator::number($id)) {
            require 'views/fruits/404.php';
            return;
        }

        $fruit = $this->fruitModel->find($id);

        if (!$fruit) {
            require 'views/fruits/404.php';
            return;
        }

        $errors = [];
        $name = $fruit['name'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $name = $_POST['name'] ?? '';

            if (!Validator::string($name, 2, 40)) {
                $errors['name'] =
                    'Nosaukumam jābūt no 2 līdz 40 simboliem.';
            }

            if (empty($errors)) {

                $this->fruitModel->update($id, $name);

                header('Location: /');
                exit;
            }
        }

        require 'views/fruits/edit.php';
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            require 'views/fruits/404.php';
            return;
        }

        $id = $_POST['id'] ?? null;

        if (!Validator::number($id)) {
            require 'views/fruits/404.php';
            return;
        }

        $this->fruitModel->delete($id);

        header('Location: /');
        exit;
    }
}