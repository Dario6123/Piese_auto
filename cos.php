<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $produs = $_POST['produs'];
    $cantitate = $_POST['cantitate'];
    $pret = $_POST['pret'];

    $sql = "INSERT INTO cos_cumparaturi (produs, cantitate, pret) VALUES ('$produs', '$cantitate', '$pret')";

    if ($conn->query($sql) === TRUE) {
        // Produs adăugat cu succes → redirecționează la index.php
        header("Location: index.php?success=1");
        exit();
    } else {
        echo "❌ Eroare: " . $conn->error;
    }

    $conn->close();
}
?>
