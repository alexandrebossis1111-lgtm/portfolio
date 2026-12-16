<?php
require __DIR__ . "/inc/infos.php";

$statut = "";
$echecEnvoi = false;
$mailtoFallback = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nom = isset($_POST["nom"]) ? trim($_POST["nom"]) : "";
    $expediteur = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $objet = isset($_POST["objet"]) ? trim($_POST["objet"]) : "";
    $message = isset($_POST["message"]) ? trim($_POST["message"]) : "";

    if ($nom === "" || $objet === "" || $message === "" || !filter_var($expediteur, FILTER_VALIDATE_EMAIL)) {
        $statut = "Veuillez compléter tous les champs avec une adresse e-mail valide.";
    } else {
        $objetSecurise = preg_replace("/[\r\n]+/", " ", "[Portfolio] " . $objet);
        $corps = "Nom : " . $nom . "\n"
            . "E-mail : " . $expediteur . "\n\n"
            . "Message :\n" . $message . "\n";
        $entetes = "From: Portfolio Alexandre Bossis <alexandre.bossis1111@gmail.com>\r\n"
            . "Reply-To: " . $expediteur . "\r\n"
            . "Content-Type: text/plain; charset=UTF-8\r\n";

        if (@mail($email, $objetSecurise, $corps, $entetes)) {
            $statut = "Votre message a bien été envoyé.";
        } else {
            $echecEnvoi = true;
            $statut = "L’envoi automatique n’est pas disponible sur ce serveur.";
            $mailtoFallback = "mailto:" . $email
                . "?subject=" . rawurlencode("[Portfolio] " . $objet)
                . "&body=" . rawurlencode("Nom : " . $nom . "\nE-mail : " . $expediteur . "\n\nMessage :\n" . $message);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Contact - Alexandre Bossis</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include __DIR__ . "/inc/menu.php"; ?>

    <main class="profils-page contact-page">
        <header class="page-hero contact-header">
            <p class="profils-label">Restons en contact</p>
            <h1>Me contacter</h1>
            <p>Une question, une proposition ou une collaboration ? Écrivez-moi directement.</p>
        </header>

        <section class="contact-layout">
            <aside class="contact-infos profil-section">
                <h2>Coordonnées</h2>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">@</span>
                    <div><span class="contact-label">E-mail</span>
                    <a href="mailto:<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"><?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?></a>
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">T</span>
                    <div><span class="contact-label">Téléphone</span>
                    <a href="tel:+33764329964"><?= htmlspecialchars($telephone, ENT_QUOTES, "UTF-8") ?></a>
                    </div>
                </div>
                <div class="contact-item">
                    <span class="contact-icon" aria-hidden="true">R</span>
                    <div><span class="contact-label">Réseaux</span>
                    <p><a href="https://www.linkedin.com/in/alexandre-bossis-bb8232389/" target="_blank" rel="noopener noreferrer">LinkedIn</a> · <a href="https://github.com/alexandrebossis1111-lgtm/portfolio" target="_blank" rel="noopener noreferrer">GitHub</a></p>
                    </div>
                </div>
            </aside>

            <form class="contact-form profil-section" id="contact" method="post" action="Contacte.php">
                <?php if ($statut !== "") { ?>
                    <p class="contact-status" role="status"><?= htmlspecialchars($statut, ENT_QUOTES, "UTF-8") ?></p>
                    <?php if ($echecEnvoi) { ?>
                        <p><a class="contact-mail-fallback" href="<?= htmlspecialchars($mailtoFallback, ENT_QUOTES, "UTF-8") ?>">Ouvrir ma messagerie</a></p>
                    <?php } ?>
                <?php } ?>

                <label>Nom
                    <input name="nom" required value="<?= htmlspecialchars(isset($_POST["nom"]) ? $_POST["nom"] : "", ENT_QUOTES, "UTF-8") ?>">
                </label>
                <label>Adresse e-mail
                    <input type="email" name="email" required value="<?= htmlspecialchars(isset($_POST["email"]) ? $_POST["email"] : "", ENT_QUOTES, "UTF-8") ?>">
                </label>
                <label>Objet
                    <input name="objet" required value="<?= htmlspecialchars(isset($_POST["objet"]) ? $_POST["objet"] : "", ENT_QUOTES, "UTF-8") ?>">
                </label>
                <label>Message
                    <textarea name="message" required><?= htmlspecialchars(isset($_POST["message"]) ? $_POST["message"] : "", ENT_QUOTES, "UTF-8") ?></textarea>
                </label>
                <button type="submit">Envoyer le message</button>
            </form>
        </section>
    </main>

    <?php include __DIR__ . "/inc/pied.php"; ?>
</body>
</html>