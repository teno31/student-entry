<?php
require_once "db_connect.php";

$id = $_POST['id'];
$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$age = $_POST['age'];
$emailAddress = $_POST['emailAddress'];

$bind = $conn->prepare("UPDATE students SET first_name  = ?, last_name = ?, age = ?, email_address = ? WHERE id = ?");
$bind->bind_param("ssisi", $firstName, $lastName, $age, $emailAddress, $id);

$bind->execute();

$conn->close();
$bind->close();

header("Location: index.php");
exit;
?>