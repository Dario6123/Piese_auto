<?php
$servername = "localhost";   // serverul local
$username = "root";        // user implicit XAMPP
$password = "";            // parola implicită XAMPP
$dbname = "piese_auto";    // numele bazei de date create în phpMyAdmin

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexiune eșuată: " . $conn->connect_error);
}
?>
