<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rediģēt</title>
</head>
<body>

<h1>Rediģēt augli</h1>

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

    <button>Atjaunot</button>

</form>

<p>
    <a href="/">Atpakaļ</a>
</p>

</body>
</html>