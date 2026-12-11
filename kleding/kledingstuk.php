<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Database/connect.php';
$conn = $conn ?? $pdo ?? null;

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$kledingstuk = null;
$foutmelding = "";

if (!$id) {
    $foutmelding = "Geen geldig kledingstuk geselecteerd.";
} elseif (!($conn instanceof PDO)) {
    $foutmelding = "Databaseverbinding niet beschikbaar.";
} else {
    try {
        $sql = "SELECT kleding_id, titel, beschrijving, maat, staat, kleur_klasse
                FROM kledingstuk
                WHERE kleding_id = :id
                LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $kledingstuk = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$kledingstuk) {
            $foutmelding = "Dit kledingstuk kon niet worden gevonden.";
        }
    } catch (PDOException $e) {
        $foutmelding = "De details konden niet worden geladen.";
    }
}

$ingelogdeNaam = $_SESSION["naam"] ?? null;
$accountHref = $ingelogdeNaam ? "../account.php" : "../login/login.php";
$accountTekst = $ingelogdeNaam ?: "Inloggen";
$kleurKlasse = $kledingstuk ? preg_replace('/[^a-zA-Z0-9_-]/', '', $kledingstuk["kleur_klasse"] ?? "image-one") : "image-one";
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $kledingstuk ? htmlspecialchars($kledingstuk["titel"]) . " - Switch" : "Kledingstuk - Switch" ?></title>
    <link rel="stylesheet" href="kledingstuk.css">
</head>
<body>

    <header class="navbar">
        <a href="../Homepage/homepage.php" class="logo">Switch</a>

        <nav class="navigation">
            <a href="../Homepage/homepage.php#kleding">Kledingstukken</a>
            <a href="../Homepage/homepage.php#about">About</a>
            <a href="<?= htmlspecialchars($accountHref) ?>" class="account-link">
                <span><?= htmlspecialchars($accountTekst) ?></span>
            </a>
        </nav>
    </header>

    <main class="detail-main">
        <a href="../Homepage/homepage.php#kleding" class="back-link">← Terug naar overzicht</a>

        <?php if (!empty($foutmelding)): ?>
            <div class="detail-card error-card">
                <h1>Kledingstuk niet beschikbaar</h1>
                <p><?= htmlspecialchars($foutmelding) ?></p>
                <a href="../Homepage/homepage.php#kleding" class="primary-button">Terug naar kledingstukken</a>
            </div>
        <?php else: ?>
            <article class="detail-card">
                <div class="detail-visual <?= htmlspecialchars($kleurKlasse ?: "image-one") ?>"></div>

                <div class="detail-info">
                    <span class="condition-badge"><?= htmlspecialchars($kledingstuk["staat"] ?? "Goede staat") ?></span>
                    <h1><?= htmlspecialchars($kledingstuk["titel"] ?? "") ?></h1>

                    <p class="detail-meta">
                        <strong>Maat:</strong> <?= htmlspecialchars($kledingstuk["maat"] ?? "Onbekend") ?>
                    </p>

                    <div class="detail-description">
                        <h2>Beschrijving</h2>
                        <p><?= nl2br(htmlspecialchars($kledingstuk["beschrijving"] ?? "")) ?></p>
                    </div>

                    <div class="detail-actions">
                        <a href="../Homepage/homepage.php#kleding" class="secondary-button">Verder zoeken</a>
                        <button type="button" class="primary-button" id="requestSwapBtn">Ruilverzoek sturen</button>
                    </div>

                    <p class="swap-feedback" id="swapFeedback" aria-live="polite"></p>
                </div>
            </article>
        <?php endif; ?>
    </main>

    <footer>
        <p>© 2026 Switch - Kledingruilplatform</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const swapBtn = document.getElementById("requestSwapBtn");
            const feedback = document.getElementById("swapFeedback");

            if (swapBtn && feedback) {
                swapBtn.addEventListener("click", () => {
                    feedback.textContent = "Je interesse in dit item is genoteerd.";
                });
            }
        });
    </script>
</body>
</html>