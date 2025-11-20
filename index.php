<?php
require_once "connection.php";

$persons = $pdo_connection->query('SELECT * FROM persons;')->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List-Employee</title>
    <link
        href="https://cdn.jsdelivr.net/npm/remixicon@4.7.0/fonts/remixicon.css"
        rel="stylesheet" />
    <link rel="stylesheet" href="./styles/styles.css">
</head>

<body>
    <header>
        <h1 class="home__title title">Data List Employee</h1>
        <form class="home__form" id="search" action="search.php" method="GET">
            <input type="text" name="search" placeholder="Search Persons" id="search">
            <button type="submit" form="search" class="btn btn__submit">Search</button>
            <a class="btn btn__update" href="./create.php">Create</a></a>
        </form>
    </header>
    <main class="grid">
        <?php foreach ($persons as $person):  ?>
            <article class="card">
                <div class="card__profile"><img src="https://images.unsplash.com/photo-1543610892-0b1f7e6d8ac1?q=80&w=687&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D" alt="Profile"></div>
                <div class="card__content">
                    <h2 class="card__title"><?= $person["name"] ?></h2>
                    <p class="card__gender"><?= $person["gender"] ?></p>
                    <div class="card__birth">
                        <p><i class="ri-calendar-todo-fill"></i> <?= $person["date_birth"] ?></p>
                        <p><i class="ri-home-heart-line"></i> <?= $person["place_birth"] ?></p>
                        <p><i class="ri-map-pin-line"></i> <?= $person["address"] ?></p>
                    </div>
                    <div class="card__action">
                        <a class="btn btn__submit" href="./detail.php?id=<?= $person["id"] ?>"><i class="ri-user-search-line"></i>Detail</a>
                        <a class="btn btn__update" href="./update.php?id=<?= $person["id"] ?>"><i class="ri-edit-2-line"></i>Update</a>
                        <a class="btn btn__delete" href="./delete.php?id=<?= $person["id"] ?>"><i class="ri-delete-bin-line"></i>Delete</a>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </main>
</body>

</html>