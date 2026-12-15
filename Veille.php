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
                <h3>PANAME : auditer la confidentialité des IA</h3>
                <p>Le 8 décembre 2026, la CNIL, l’ANSSI et l’Inria ont publié PANAME, une bibliothèque open source permettant d’évaluer les risques d’inférence, de reconstruction et d’extraction de données dans les modèles d’IA. Cet outil aide les entreprises à sécuriser davantage leurs modèles.</p>
                <p><strong>Source :</strong> <a href="https://www.cnil.fr/fr/paname" target="_blank" rel="noopener noreferrer">CNIL – 8 décembre 2026</a></p>
            </article>
            <article class="profil-section">
                <span class="card-number">02</span>
                <h3>Les cyberattaques boostées à l’IA</h3>
                <p>En 2026, plusieurs campagnes automatisées ont utilisé l’intelligence artificielle pour accélérer le phishing, explorer les failles et mener des attaques à grande échelle. Les pirates peuvent ainsi traiter davantage de cibles en moins de temps, rendant la surveillance humaine et les protections automatisées indispensables.</p>
                <p><strong>Source :</strong> <a href="https://www.fbi.gov/investigate/cyber" target="_blank" rel="noopener noreferrer">FBI – Intelligence et cybercriminalité</a></p>
            </article>
        </section>
    </main>

    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>