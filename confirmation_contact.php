<?php include 'includes/header.php'; ?>

<section style="text-align: center; padding: 3rem 1rem;">
    <h2>📩 Message envoyé avec succès</h2>

    <?php
        $nom = isset($_GET['nom']) ? htmlspecialchars($_GET['nom']) : 'Cher visiteur';
    ?>

    <p style="font-size: 1.2rem; margin-top: 1rem;">
        Merci <strong><?= $nom ?></strong> pour votre message.<br>
        Nous vous répondrons dans les plus brefs délais.<br>
        Vous pouvez aussi nous appeler directement si besoin.
    </p>

    <a href="index.php" class="btn" style="margin-top: 2rem;">⬅️ Retour à l’accueil</a>
</section>

<?php include 'includes/footer.php'; ?>
