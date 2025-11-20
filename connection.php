<?php
try {
    $pdo_connection = new PDO(dsn: "mysql:host=localhost;dbname=employee", username: "root", password: "yourpassword");
    $pdo_connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    error_log("===>Connected successfully<===");
} catch (\Exception $e) {
    die($e->getMessage());
}
