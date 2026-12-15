<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes projets - Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . "/inc/menu.php"; ?>
    <main class="profils-page">
        <header class="page-hero">
            <p class="profils-label">Portfolio de réalisations</p>
            <h1>Mes projets</h1>
            <p>Une sélection de travaux réalisés dans le cadre de ma formation BTS SIO.</p>
        </header>

        <section class="profils-grid content-grid">
            <article class="profil-section"><span class="card-number">01</span><h3>TechSolutions</h3><p>Site vitrine et espace salariés : HTML, CSS, PHP, MySQL.</p></article>
            <article class="profil-section"><span class="card-number">02</span><h3>Colis Suspect</h3><p>Projet en binôme de sensibilisation au phishing dans un laboratoire sécurisé.</p></article>
            <article class="profil-section"><span class="card-number">03</span><h3>Adressage IP</h3><p>Étude IPv4, IPv6, masques, CIDR et VLSM.</p></article>
            <article class="profil-section"><span class="card-number">04</span><h3>Réseaux sans fil</h3><p>Étude du Wi-Fi, des canaux et de la sécurité WPA2/WPA3.</p></article>
            <article class="profil-section"><span class="card-number">05</span><h3>Virtualisation</h3><p>Travaux sur VirtualBox et installation de Windows 11.</p></article>
            <article class="profil-section"><span class="card-number">06</span><h3>Python</h3><p>Exercices sur les variables, conditions et boucles.</p></article>
            <article class="profil-section"><span class="card-number">07</span><h3>Portfolio personnel</h3><p>Création de ce site en HTML, CSS et PHP.</p></article>
            <article class="profil-section"><span class="card-number">08</span><h3>MS-DOS</h3><p>Travaux sur les commandes Windows et les scripts batch.</p></article>
        </section>
    </main>
    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>