<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profils - Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include __DIR__ . "/inc/menu.php"; ?>
    <main class="profils-page profile-page">
      <header class="page-hero">
        <div>
          <p class="profils-label">À propos de moi</p>
          <h1>Alexandre Bossis</h1>
          <h2 style="color:#ffffff !important"><strong style="color:#ffffff !important">Étudiant en BTS SIO</strong></h2>
        </div>
      </header>

      <section class="profils-social">
        <article class="profil-card">
          <span class="profil-card-icon">in</span>
          <div>
            <h3>LinkedIn</h3>
            <p>Découvrez mon parcours professionnel et mes expériences.</p>
          </div>
          <a href="https://www.linkedin.com/in/alexandre-bossis-bb8232389/" target="_blank" rel="noopener noreferrer">Voir le profil</a>
        </article>

        <article class="profil-card">
          <span class="profil-card-icon">GH</span>
          <div>
            <h3>GitHub</h3>
            <p>Consultez mes projets et mes réalisations personnelles.</p>
          </div>
          <a href="https://github.com/alexandrebossis1111-lgtm/portfolio" target="_blank" rel="noopener noreferrer">Voir le portfolio</a>
        </article>
      </section>

      <section class="profils-grid">
        <article class="profil-section">
          <h3>Formation et diplômes</h3>
          <ul class="profils-tags">
            <li>BTS SIO option SLAM (en cours)</li><li>BAC STI2D</li>
            <li>Brevet des collèges</li>
            <li>Brevet d'Initiation à l'Aéronautique</li>
          </ul>
        </article>

        <article class="profil-section">
          <h3>Langues parlées</h3>
          <ul class="profils-list">
            <li><strong>Français</strong><span>Langue natale</span></li>
            <li><strong>Anglais</strong><span>Niveau scolaire</span></li>
            <li><strong>Espagnol</strong><span>Niveau scolaire</span></li>
          </ul>
        </article>

      </section>
    <p><a href="Competences.php">Découvrir mes compétences techniques</a></p></main>
  <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
  </html>