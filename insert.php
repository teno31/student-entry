<?php
require_once "db_connect.php";
session_start();

$firstName = $_POST['firstName'];
$lastName = $_POST['lastName'];
$age = $_POST['age'];
$emailAddress = $_POST['emailAddress'];

$bind = $conn->prepare("INSERT INTO students (first_name, last_name, age, email_address) VALUES (?,?,?,?)");
$bind->bind_param("ssis", $firstName, $lastName, $age, $emailAddress);

if ($bind->execute()){
    $_SESSION['message'] = 'Student added successfully';
    $_SESSION['success'] = true;
    $_SESSION['showToast'] = true;
} else {
    $_SESSION['message'] = 'Error during data submission';
    $_SESSION['success'] = false;
    $_SESSION['showToast'] = true;
}

$conn->close();
$bind->close();

header("Location: index.php");
exit;
?>