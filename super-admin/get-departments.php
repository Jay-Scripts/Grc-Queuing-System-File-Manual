<?php
include '../connection.php';

$query = "SELECT * FROM tbl_department";
$result = $conn->query($query);

$departments = array();
while ($row = $result->fetch_assoc()) {
    $departments[] = $row;
}

echo json_encode($departments);

$conn->close();
?>
