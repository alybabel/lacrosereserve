<?php include 'includes/header.php'; ?>
<link rel="stylesheet" href="css/style.css">

<section>
    <h2 class="section-title">Contactez-nous</h2>

    <form action="traitement_contact.php" method="POST" class="reservation-form">
        <label for="nom">Nom :</label>
        <input type="text" name="nom" id="nom" required>

        <label for="telephone">Téléphone :</label>
        <input type="tel" name="telephone" id="telephone" required>

        <label for="message">Votre message :</label>
        <textarea name="message" id="message" rows="5" required></textarea>

        <button type="submit" class="btn">Envoyer</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
