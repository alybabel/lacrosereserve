<?php
include 'db/config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $telephone = htmlspecialchars($_POST['telephone']);
    $message = htmlspecialchars($_POST['message']);

    // Insertion dans la table "contacts"
    $stmt = $pdo->prepare("INSERT INTO contacts (nom, telephone, message) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $telephone, $message]);

    // Redirige vers page de confirmation
    header("Location: confirmation_contact.php?nom=" . urlencode($nom));
    exit();
}
?>
