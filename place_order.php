<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $cake = $_POST['cake'];
    $address = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO orders(name, phone, cake, address) VALUES (?, ?, ?, ?)");

    $stmt->bind_param("ssss", $name, $phone, $cake, $address);

    if ($stmt->execute()) {
        header("Location: ../index.php?success=1");
        exit();
    } else {
        header("Location: ../index.php?error=1");
        exit();
    }
}
?>