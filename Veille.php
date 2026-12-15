<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Veille technologique - Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . "/inc/menu.php"; ?>

    <main class="profils-page veille-page">
        <header class="page-hero">
            <p class="profils-label">Veille technologique</p>
            <h1>IA &amp; cybersécurité</h1>
            <p>Les dernières actualités sur les attaques, la défense, les vulnérabilités et les nouvelles pratiques liées à l’intelligence artificielle.</p>
        </header>

        <section class="profils-grid content-grid">
            <article class="profil-section">
                <span class="card-number">01</span>
                <h3>L’IA au service de la cybersécurité</h3>
                <p>L’intelligence artificielle analyse les logs, détecte les comportements suspects et automatise la réponse aux incidents pour protéger les systèmes.</p>
            </article>
            <article class="profil-section">
                <span class="card-number">02</span>
                <h3>Les risques liés à l’IA</h3>
                <p>L’IA facilite le phishing, les cyberattaques automatisées et les faux contenus. Ses résultats doivent être contrôlés pour éviter les erreurs et les usages malveillants.</p>
            </article>
        </section>
    </main>

    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>