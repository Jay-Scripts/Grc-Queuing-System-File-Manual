<?php
$servername = getenv("DB_HOST") ?: "localhost"; // DB_HOST set by docker-compose; XAMPP uses localhost
$username = "root";
$password = "";
$dbname = "grc";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// XAMPP default: the app relies on non-strict mode for columns without defaults.
$conn->query("SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION'");
?>
