<!DOCTYPE html>
<html>
<head>
    <title>Create Fruit</title>
</head>
<body>

<h1>Create Fruit</h1>

<form method="POST" action="/store">

    <input
        type="text"
        name="name"
        placeholder="Fruit name"
        value="<?= htmlspecialchars($_POST['name'] ?? '') ?>"
    >

    <?php if (isset($errors['name'])) : ?>
        <p><?= $errors['name'] ?></p>
    <?php endif; ?>

    <button>Create</button>

</form>

<a href="/">Back</a>

</body>
</html>