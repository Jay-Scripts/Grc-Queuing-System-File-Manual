<?php
require_once __DIR__ . "/../auto_login.php";
include "../connection.php";

$user_id = $_SESSION['user_id'];
$fname = $_POST['fname'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$query = "UPDATE tbl_user SET fname='$fname', password='$password', updation=NOW() WHERE user_id='$user_id'";
if (mysqli_query($conn, $query)) {
    $_SESSION['success'] = "Information updated successfully.";
} else {
    $_SESSION['error'] = "Failed to update information.";
}

header("Location: manage-settings.php");
exit();
?>
