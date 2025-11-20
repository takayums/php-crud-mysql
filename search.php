<?php
require_once "connection.php";

$search = $_GET["search"] ?? "";

if ($search === "") {
    $person = null;
} else {
    $pattern = "%" . $search . "%";
    $sql = "SELECT * FROM persons WHERE name LIKE :pattern";
    $stmt = $pdo_connection->prepare($sql);
    $stmt->execute(compact("pattern"));
    $persons = $stmt->fetchAll();
}


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search - Employee</title>
    <link rel="stylesheet" href="./styles/styles.css">
</head>

<body>
    <main class="center flex_col">
        <h1 class="title">Search Person of Employee</h1>
        <form class="home__form" id="search" action="search.php" method="GET">
            <input type="text" name="search" placeholder="Search Persons" id="search">
            <button type="submit" form="search" class="btn btn__submit btn">Search</button>
        </form>

        <div class="center grid">
            <?php if ($persons) { ?>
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
            <?php } else { ?>
                <p>Tidak ada data</p>
            <?php } ?>

        </div>
    </main>
</body>

</html>