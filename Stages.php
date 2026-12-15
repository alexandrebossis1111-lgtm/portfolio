<!DOCTYPE html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Stages - Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
  </head>
  <body>
    <?php include __DIR__ . "/inc/menu.php"; ?>
    <main class="profils-page stages-page">
      <header class="page-hero">
        <p class="profils-label">Expériences professionnelles</p>
        <h1>Mes stages &amp; expériences</h1>
        <p>Découvrez mon parcours professionnel, mes missions et mes apprentissages.</p>
      </header>

      <section class="timeline" aria-label="Liste des expériences">
        <article class="timeline-item timeline-future">
          <div class="timeline-year">2028</div>
          <div class="timeline-card">
            <span class="experience-status">Deuxième année BTS SIO</span>
            <h2>Stage BTS SIO</h2>
            <p>Stage à venir. Entreprise et mission à compléter.</p>
            <a class="timeline-button" href="Stage2.php">Consulter le journal</a>
          </div>
        </article>

        <article class="timeline-item timeline-future">
          <div class="timeline-year">2027</div>
          <div class="timeline-card">
            <span class="experience-status">Première année BTS SIO</span>
            <h2>Stage BTS SIO</h2>
            <p>Stage à venir. Entreprise et mission à compléter.</p>
            <a class="timeline-button" href="Stage1.php">Consulter le journal</a>
          </div>
        </article>

        <article class="timeline-item">
          <div class="timeline-year">2026</div>
          <div class="timeline-card timeline-card-with-image">
            <div>
              <span class="experience-status">Emploi saisonnier</span>
              <h2>Travail d’été</h2>
              <p>VVF Collonges-la-Rouge.</p>
            </div>
            <img src="images/images vvf.jpg" alt="Logo VVF">
          </div>
        </article>

        <article class="timeline-item">
          <div class="timeline-year">2024</div>
          <div class="timeline-card timeline-card-with-image">
            <div>
              <span class="experience-status">Stage – 2 semaines</span>
              <h2>Marketing chez Rugby Approved</h2>
              <p>Stage de marketing à Brive-la-Gaillarde (19100).</p>
            </div>
            <img src="images/images rugby Approved.jpg" alt="Logo Rugby Approved">
          </div>
        </article>

        <article class="timeline-item">
          <div class="timeline-year">2023</div>
          <div class="timeline-card timeline-card-with-image">
            <div>
              <span class="experience-status">Stage</span>
              <h2>Chèvrerie à Branceilles</h2>
              <p>Fabrication de fromage, soin des chèvres et traite.</p>
            </div>
            <img src="images/images.jpg" alt="Logo chèvrerie">
          </div>
        </article>
      </section>
    </main>
  <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>
