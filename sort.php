<?php
require_once "db_connect.php";

$sort = $_GET['sort'];

$whitelistedColumns = ['firstName', 'lastName', 'emailAddress'];

$sortColumns = explode(",", $sort);

$finalColumns = [];

foreach($sortColumns as $sortCol) {
    $sortCol = trim($sortCol);
    if (in_array($sortCol, $whitelistedColumns, true)) {
        $finalColumns[] = $sortCol;
    }
}


$orderBy = implode(', ', $finalColumns) . " " . "ASC";

$bind = $conn->prepare("SELECT * FROM students ORDER BY $orderBy");
$re
?>