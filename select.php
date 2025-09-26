<?php
require_once "db_connect.php";

$sort = $_GET['sort'] ?? 'id';

$whitelistedColumns = ['id', 'first_name', 'last_name', 'email_address'];

$sortColumns = explode(",", $sort);

$finalColumns = [];

foreach($sortColumns as $sortCol) {
    $sortCol = trim($sortCol);
    if (in_array($sortCol, $whitelistedColumns, true)) {
        $finalColumns[] = $sortCol;
    }
}

$orderBy = implode(', ', $finalColumns) . " " . "ASC";

$sql = "SELECT * FROM students ORDER BY $orderBy";
$result = $conn->query($sql);

$students = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = [
            'id' => $row['id'],
            'firstName' => $row['first_name'],
            'lastName' => $row['last_name'],
            'age' => $row['age'],
            'emailAddress' => $row['email_address']
        ];
    }
}

$conn->close();

return $students;
?>
