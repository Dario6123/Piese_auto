<?php
include 'db.php';


if($_SERVER["REQUEST_METHOD"] == "POST"){
    $nume = $_POST['nume'];
    $email = $_POST['email'];
    $mesaj = $_POST['mesaj'];

    $sql = "INSERT INTO contact (nume, email, mesaj) VALUES ('$nume', '$email', '$mesaj')";

    if($conn->query($sql) === TRUE){
        echo "Mesajul a fost trimis!";
    } else {
        echo "Eroare: " . $conn->error;
    }

    $conn->close();
}
?>

