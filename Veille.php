<?php
$flux = [
    "IA & cybersécurité" => "https://news.google.com/rss/search?q=intelligence+artificielle+cybersecurite&hl=fr&gl=FR&ceid=FR:fr"
];

$articles = [];
$context = stream_context_create([
    "http" => [
        "timeout" => 8,
        "header" => "User-Agent: Portfolio-Alexandre-Bossis\r\n"
    ]
]);

$motIntelligenceArtificielle = "/intelligence artificielle|\bia\b|copilot|chatgpt|openai|machine learning|deep learning|gpt|llm|générative|generative/i";
$motCybersecurite = "/cyber|sécurité|securite|vulnerabilit|attaque|ransomware|phishing|faille|pirat|malware|anssi|chiffrement|defense|défense/i";

$articlesVus = [];

foreach ($flux as $categorie => $url) {
    $contenu = @file_get_contents($url, false, $context);

    if ($contenu === false) {
        continue;
    }

    $xml = @simplexml_load_string($contenu);

    if ($xml === false) {
        continue;
    }

    foreach ($xml->channel->item as $item) {
        $date = strtotime(trim((string) $item->pubDate));
        $titre = trim((string) $item->title);
        $lien = trim((string) $item->link);

        $description = trim(strip_tags((string) $item->description));
        $textePertinent = $titre . " " . $description;

        if ($titre === "" || $lien === "") {
            continue;
        }

        $contientIA = preg_match($motIntelligenceArtificielle, $textePertinent) === 1;
        $contientCyber = preg_match($motCybersecurite, $textePertinent) === 1;

        if (!$contientIA || !$contientCyber) {
            continue;
        }

        $titreNormalise = function_exists("mb_strtolower")
            ? mb_strtolower(preg_replace("/\s+/", " ", $titre), "UTF-8")
            : strtolower(preg_replace("/\s+/", " ", $titre));

        if (isset($articlesVus[$titreNormalise])) {
            continue;
        }

        $articles[] = [
            "titre" => $titre,
            "lien" => $lien,
            "date" => $date === false ? 0 : $date,
            "categorie" => $categorie
        ];
        $articlesVus[$titreNormalise] = true;
    }
}

usort($articles, function ($a, $b) {
    return $b["date"] <=> $a["date"];
});

$articles = array_slice($articles, 0, 12);
?>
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

        <div class="veille-toolbar">
            <span>Flux RSS actualisé automatiquement</span>
            <strong><?= count($articles) ?> actualités</strong>
        </div>

        <div class="veille">
            <?php if (empty($articles)) { ?>
                <p>Actualités temporairement indisponibles.</p>
            <?php } ?>

            <?php foreach ($articles as $article) { ?>
                <article class="actualite">
                    <span class="categorie"><?= htmlspecialchars($article["categorie"], ENT_QUOTES, "UTF-8") ?></span>
                    <h2><?= htmlspecialchars($article["titre"], ENT_QUOTES, "UTF-8") ?></h2>

                    <?php if ($article["date"] > 0) { ?>
                        <p>Date : <?= date("d/m/Y", $article["date"]) ?></p>
                    <?php } ?>

                    <?php if (preg_match('~^https?://~i', $article["lien"])) { ?>
                        <a href="<?= htmlspecialchars($article["lien"], ENT_QUOTES, "UTF-8") ?>" target="_blank" rel="noopener noreferrer">Lire l'article</a>
                    <?php } ?>
                </article>
            <?php } ?>
        </div>
    </main>

    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>