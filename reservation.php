<?php include 'includes/header.php'; ?>
<?php include 'db/config.php'; ?>
<link rel="stylesheet" href="css/style.css">

<section>
    <h2 class="section-title">Réserver une Offre</h2>

    <form action="traitement_reservation.php" method="POST" class="reservation-form">
        <label for="nom">Nom complet :</label>
        <input type="text" name="nom" id="nom" required>

        <label for="telephone">Téléphone :</label>
        <input type="tel" name="telephone" id="telephone" required>

        <label for="type_offre">Type d'offre :</label>
        <select name="type_offre" id="type_offre" required>
            <optgroup label="Activités">
                <option value="quad">Quad</option>
                <option value="4x4">4x4</option>
                <option value="pirogue">Pirogue</option>
                <option value="dromadaire">Dromadaire</option>
            </optgroup>
            <optgroup label="Restauration">
                <option value="restauration_simple">Restauration simple</option>
                <option value="piscine_restauration">Piscine + Restauration</option>
                <option value="chambre_restauration">Chambre + Restauration</option>
            </optgroup>
        </select>

        <label for="date">Date de réservation :</label>
        <input type="date" name="date" id="date" required>

        <label for="message">Message (optionnel) :</label>
        <textarea name="message" id="message" rows="4"></textarea>

        <button type="submit" class="btn">Envoyer la réservation</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
