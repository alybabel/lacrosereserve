<!-- index.php -->
<?php include 'includes/header.php'; ?>

  <link rel="stylesheet" href="css/style.css">

<img src="images/img1.jpg" alt="Lac Rose" class="main-image">

<section>
    <h2 class="section-title">À propos du Lac Rose</h2>
    <p>
        Le Lac Rose, également appelé lac Retba, est un lac salé situé au Sénégal, célèbre pour sa couleur rose unique due à des micro-organismes et sa forte salinité. C’est un site touristique très prisé offrant une variété d’activités.
    </p>
</section>

<section id="menu">
    <h2 class="section-title">Nos Activités</h2>
    <div class="activity-grid">
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Quads">
            <h3>Quads / Buggy</h3>
            <p>Explorez les dunes du Lac Rose en quad !</p>
            <a href="gestion/quads.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img1.jpg" alt="4x4">
            <h3>4x4</h3>
            <p>Faites votre venture en 4x4 autour du lac.</p>
            <a href="gestion/4x4.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img1.jpg" alt="Pirogues">
            <h3>Pirogues</h3>
            <p>Balade sur le lac en pirogue traditionnelle.</p>
            <a href="gestion/pirogues.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Restauration">
            <h3>Restauration</h3>
            <p>Dégustez des plats locaux en bord du lac.</p>
            <a href="gestion/restauration.php" class="btn">Voir plus</a>
        </div>
        <!-- Ajoute les autres activités ici -->
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Dromadaires">
            <h3>Dromadaires</h3>
            <p>Baladez en dromadaires sur les dunes du lac.</p>
            <a href="gestion/dromodaires.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Cheval">
            <h3>Cheval</h3>
            <p>Baladez en chevaux sur les dunes du lac.</p>
            <a href="gestion/cheval.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Villas">
            <h3>Villas</h3>
            <p>Location de villas ou Appartements au Lac .</p>
            <a href="gestion/villas.php" class="btn">Voir plus</a>
        </div>
        <div class="activity-card">
            <img src="images/img2.jpg" alt="Piscines">
            <h3>Piscines</h3>
            <p>Balignadedans les piscines du lac.</p>
            <a href="gestion/piscines.php" class="btn">Voir plus</a>
        </div>
        
    </div>
</section>

<?php include 'includes/footer.php'; ?>
