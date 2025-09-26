<?php
include 'db/config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $type_offre = htmlspecialchars($_POST['type_offre']);
    $date = $_POST['date'];
    $message = htmlspecialchars($_POST['message']);

    $stmt = $pdo->prepare("INSERT INTO reservations (nom, telephone, type_offre, date_reservation, message) 
                           VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nom, $telephone, $type_offre, $date, $message]);

    // Rediriger vers la page de confirmation
    header("Location: confirmation_reservation.php?nom=" . urlencode($nom));
    exit();
}
?>
