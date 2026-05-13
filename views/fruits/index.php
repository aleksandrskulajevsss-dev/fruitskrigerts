<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Augļi</title>
</head>
<body>

<h1>Visi augļi</h1>

<form method="GET">
    <input
        type="text"
        name="search"
        placeholder="Meklēt..."
        value="<?= htmlspecialchars($search) ?>"
    >

    <button>Meklēt</button>
</form>

<p>
    <a href="/create">Pievienot augli</a>
</p>

<ul>
    <?php foreach ($fruits as $fruit): ?>

        <li>

            <?= htmlspecialchars($fruit['name']) ?>

            <a href="/show?id=<?= $fruit['id'] ?>">
                Skatīt
            </a>

            <a href="/edit?id=<?= $fruit['id'] ?>">
                Rediģēt
            </a>

            <form
                method="POST"
                action="/delete"
                style="display:inline;"
            >
                <input
                    type="hidden"
                    name="id"
                    value="<?= $fruit['id'] ?>"
                >

                <button>Dzēst</button>
            </form>

        </li>

    <?php endforeach; ?>
</ul>

</body>
</html>