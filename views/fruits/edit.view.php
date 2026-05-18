<!DOCTYPE html>
<html>
<head>
    <title>Edit Fruit</title>
</head>
<body>

<h1>Edit Fruit</h1>

<form method="POST" action="/update">

    <input
        type="hidden"
        name="id"
        value="<?= $fruit['id'] ?>"
    >

    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($fruit['name']) ?>"
    >

    <?php if (isset($errors['name'])) : ?>
        <p><?= $errors['name'] ?></p>
    <?php endif; ?>

    <button>Update</button>

</form>

<a href="/">Back</a>

</body>
</html> 