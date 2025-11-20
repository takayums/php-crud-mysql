<?php require_once "connection.php";
try {
    if (!empty($_POST)) {
        $name = $_POST["name"];
        $gender = $_POST["gender"];
        $address = $_POST["address"];
        $place_birth = $_POST["place_birth"];
        $date_birth = date("Y-m-d", strtotime($_POST["date_birth"]));
        $number_hp = $_POST["number_hp"];
        $user = $pdo_connection->prepare("INSERT INTO persons (name, gender, address, place_birth, date_birth, number_hp) VALUES (:name, :gender, :address, :place_birth, :date_birth, :number_hp)");

        $user->execute(compact("name", "gender", "address", "place_birth", "date_birth", "number_hp"));
        error_log("Data Successfully Created");
        header("Location: index.php");
        exit();
    }
} catch (\Exception $e) {
    die($e->getMessage());
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create-Employee</title>
    <link rel="stylesheet" href="./styles/styles.css">
</head>

<body>
    <form class="form" action="create.php" method="POST">
        <h1 class="title">Create Form Employee</h1>
        <div class="flex_col">
            <label for="name">Name</label>
            <input type="text" name="name" placeholder="Your Name" id="name">
        </div>

        <div class="flex_row">
            <div class="flex_col">
                <label for="place_birth">Place of Birth</label>
                <input type="text" name="place_birth" id="place_birth" placeholder="Place of Birth">
            </div>
            <div class="flex_col">
                <label for="number_hp">Number Hp.</label>
                <input type="text" id="number_hp" name="number_hp" placeholder="Your Number Phone">
            </div>
        </div>
        <div class="flex_row">
            <div class="flex_col">
                <label for="gender">Gender</label>
                <select name="gender" id="gender">
                    <option value="female">Female</option>
                    <option value="male">Male</option>
                </select>
            </div>
            <div class="flex_col">
                <label for="date_birth">Date of Birth</label>
                <input type="date" name="date_birth" id="date_birth">
            </div>
        </div>
        <div class="flex_col">
            <label for="address">Address</label>
            <textarea name="address" placeholder="Your Address" id="address" rows="5"></textarea>
        </div>

        <button type="submit" class="btn btn__submit">Submit</button>
    </form>
</body>

</html>