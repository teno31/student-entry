<?php
require_once "db_connect.php";
session_start();

$id = $_POST['id'];

$bind = $conn->prepare("DELETE FROM students WHERE id = ?");
$bind->bind_param("i", $id);

if ($bind->execute()){
    $_SESSION['message'] = 'Student deleted successfully';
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
?>