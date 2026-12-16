<?php
session_start();
if (!isset($_SESSION['success']) || !isset($_SESSION['redirect_url'])) {
    header("Location: login.php");
    exit();
}
header("Location: " . $_SESSION['redirect_url']);
exit();
?>