<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pievienot</title>
</head>
<body>

<h1>Pievienot augli</h1>

<form method="POST">

    <input
        type="text"
        name="name"
        value="<?= htmlspecialchars($name) ?>"
    >

    <?php if (isset($errors['name'])): ?>
        <p>
            <?= htmlspecialchars($errors['name']) ?>
        </p>
    <?php endif; ?>

    <button>Saglabāt</button>

</form>

<p>
    <a href="/">Atpakaļ</a>
</p>

</body>
</html>