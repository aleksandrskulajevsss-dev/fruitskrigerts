<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Augļi</title>

    <link rel="stylesheet" href="/style.css">
</head>
<body>

<nav>
    <a href="/">Visi augļi</a>

    <a href="/create">
        Izveidot augli
    </a>
</nav>

<hr>

<h1>Augļi</h1>

<form method="GET" class="search-form">

    <label>
        Nosaukums satur:
    </label>

    <input
        type="text"
        name="search"
        value="<?= htmlspecialchars($search) ?>"
    >

    <button>Atlasīt</button>

</form>

<ul class="fruit-list">

<?php foreach ($fruits as $fruit) : ?>

    <li>

        <div class="fruit-row">

            <a
                class="fruit-name"
                href="/show?id=<?= $fruit['id'] ?>"
            >
                <?= htmlspecialchars($fruit['name']) ?>
            </a>

            <div class="actions">

                <a
                    class="edit-btn"
                    href="/edit?id=<?= $fruit['id'] ?>"
                >
                    Rediģēt
                </a>

                <form
                    method="POST"
                    action="/delete"
                >
                    <input
                        type="hidden"
                        name="id"
                        value="<?= $fruit['id'] ?>"
                    >

                    <button class="delete-btn">
                        Dzēst
                    </button>
                </form>

            </div>

        </div>

    </li>

<?php endforeach; ?>

</ul>

</body>
</html>