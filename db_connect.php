<?php
// db_connect.php
$host = "localhost";
$user = "root";
$pass = ""; 
$dbname = "ssms";

// Disable automatic exception throwing so MySQL errors don't crash PHP
mysqli_report(MYSQLI_REPORT_OFF);

$conn = @new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    // Log error quietly without printing text that breaks JSON
    error_log("Database Connection Error: " . $conn->connect_error);
}
?>