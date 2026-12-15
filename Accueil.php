<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portfolio Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body id="Accueil">
    <?php include __DIR__ . "/inc/menu.php"; ?>

    <main class="profils-page accueil-page">
      <header class="page-hero accueil-hero">
        <div class="accueil-identite">
          <img class="accueil-photo" src="images/photo_cv.png" alt="Portrait d'Alexandre Bossis">
          <div>
            <p class="profils-label">Bienvenue sur mon portfolio</p>
            <h1>Alexandre Bossis</h1>
            <h2>Étudiant en <strong>BTS SIO</strong> • Option SLAM</h2>
          </div>
        </div>
        <a class="accueil-cv-button" href="images/CV_BOSSIS_Alexandre.pdf" target="_blank" rel="noopener noreferrer">Télécharger mon CV</a>
      </header>

      <section class="accueil-intro profil-section">
        <span class="card-number">?</span>
        <h2 id="qui-suis-je">Qui suis-je ?</h2>
        <p>Étudiant au lycée Bahuet à Brive-la-Gaillarde, je m'intéresse à la programmation et au développement informatique.</p>
      </section>

      <section class="profils-grid accueil-grid">
        <article class="profil-section">
          <div class="accueil-card-title"><span class="card-number">01</span><h3>Mes motivations</h3></div>
          <p>Je souhaite apprendre à développer des applications, comprendre le fonctionnement des programmes et résoudre des problèmes informatiques. Mes stages me permettront de découvrir le monde professionnel.</p>
        </article>

        <article class="profil-section">
          <div class="accueil-card-title"><span class="card-number">02</span><h3>Mes objectifs</h3></div>
          <p>Je souhaite poursuivre mes études après le BTS et m’orienter vers le développement informatique. Je m’intéresse également à la cybersécurité.</p>
        </article>

        <article class="profil-section">
          <div class="accueil-card-title"><span class="card-number">03</span><h3>Centres d’intérêt</h3></div>
          <p>Football en club à l'ASCC, batterie depuis l'âge de 6 ans et participation à la Banda Étincelle Branceillaise.</p>
        </article>

        <article class="profil-section">
          <div class="accueil-card-title"><span class="card-number">04</span><h3>Bénévolat</h3></div>
          <p>Aide à la mairie lors des fêtes : préparation et organisation de la fête communale.</p>
        </article>
      </section>
    </main>
<?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>