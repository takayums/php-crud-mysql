<?php
require_once "connection.php";

$id = $_GET["id"];
$sql = "DELETE FROM persons WHERE id = :id ;";
$stmt = $pdo_connection->prepare($sql);
$stmt->execute(["id" => $id]);
$person = $stmt->fetch();
