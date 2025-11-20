<?php require_once "connection.php";

$id = $_GET["id"];
$stmt = $pdo_connection->prepare("SELECT * FROM persons WHERE id=:id");
$stmt->execute(["id" => $id]);
$person = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail - Employee</title>
    <link rel="stylesheet" href="./styles/styles.css">
</head>

<body>
    <h1 class="title">Detail Employee</h1>
    <main class="center">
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
                    <button class="btn__detail"><a href="./detail.php?id=<?= $person["id"] ?>"><i class="ri-user-search-line"></i>Detail</a></button>
                    <button class="btn__update"><a href="./update.php?id=<?= $person["id"] ?>"><i class="ri-edit-2-line"></i>Update</a></button>
                    <button class="btn__delete"><a href="./delete.php?id=<?= $person["id"] ?>"><i class="ri-delete-bin-line"></i>Delete</a></button>
                </div>
            </div>
        </article>
    </main>
</body>

</html>