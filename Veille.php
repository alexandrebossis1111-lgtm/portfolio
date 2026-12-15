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
                <h3>Détection des cyberattaques</h3>
                <p>L’intelligence artificielle analyse les logs, les comportements anormaux et les activités réseau pour détecter plus rapidement les attaques.</p>
            </article>
            <article class="profil-section">
                <span class="card-number">02</span>
                <h3>Attaques par intelligence artificielle</h3>
                <p>Les attaques utilisent l’IA pour générer des campagnes de phishing plus réalistes, automatiser des scans de vulnérabilités et améliorer leurs techniques.</p>
            </article>
            <article class="profil-section">
                <span class="card-number">03</span>
                <h3>Protection des systèmes</h3>
                <p>Les outils de cybersécurité utilisent l’apprentissage automatique pour identifier les menaces, limiter les intrusions et accélérer la réponse aux incidents.</p>
            </article>
            <article class="profil-section">
                <span class="card-number">04</span>
                <h3>Limites et risques</h3>
                <p>Les décisions automatiques doivent être vérifiées : les biais, les faux positifs et les données manipulées peuvent réduire la fiabilité des systèmes.</p>
            </article>
        </section>
    </main>

    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>