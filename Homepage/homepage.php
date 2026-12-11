<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Database/connect.php';
$conn = $conn ?? $pdo ?? null;

$kledingstukken = [];
$dbError = "";

if ($conn instanceof PDO) {
    try {
        $sql = "SELECT kleding_id, titel, beschrijving, maat, staat, kleur_klasse
                FROM kledingstuk
                ORDER BY kleding_id ASC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        $kledingstukken = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $dbError = "Kledingstukken konden niet worden geladen.";
    }
} else {
    $dbError = "Databaseverbinding niet beschikbaar.";
}

// Verdeel de items over twee rijen (zoals je huidige ontwerp)
$rijEen = array_slice($kledingstukken, 0, 5);
$rijTwee = array_slice($kledingstukken, 5);

$ingelogdeNaam = $_SESSION["naam"] ?? null;
$accountHref = $ingelogdeNaam ? "../account.php" : "../login/login.php";
$accountTekst = $ingelogdeNaam ?: "Inloggen";
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Switch - Kledingruilplatform</title>
    <link rel="stylesheet" href="homepage.css">
</head>
<body>

    <header class="navbar">
        <a href="homepage.php" class="logo">Switch</a>

        <nav class="navigation">
            <a href="#kleding">Ruilen</a>
            <a href="#about">About</a>

            <div class="dropdown">
                <a href="#kleding">Kledingstukken ⌄</a>
            </div>

            <button type="button" class="icon-button" id="searchToggle" aria-label="Zoeken">⌕</button>

            <a href="<?= htmlspecialchars($accountHref) ?>" class="account-link" id="accountLink" aria-label="<?= htmlspecialchars($accountTekst) ?>">
                <svg class="account-icon" viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="12" cy="8" r="4"></circle>
                    <path d="M4 20c0-3.3 2.7-6 6-6h4c3.3 0 6 2.7 6 6"></path>
                </svg>
                <span class="account-label" id="accountLabel"><?= htmlspecialchars($accountTekst) ?></span>
            </a>
        </nav>
    </header>

    <main>
        <section class="products-section" id="kleding">
            <div class="section-header">
                <div>
                    <h2>Ontdek kledingstukken</h2>
                    <p>Bekijk wat andere gebruikers aanbieden.</p>
                </div>

                <a href="../kleding/plaatsen.php" class="add-button">+ Kleding toevoegen</a>
            </div>

            <?php if (!empty($dbError)): ?>
                <p class="empty-message"><?= htmlspecialchars($dbError) ?></p>
            <?php elseif (empty($kledingstukken)): ?>
                <p class="empty-message">Er zijn momenteel nog geen kledingstukken beschikbaar.</p>
            <?php else: ?>

                <!-- Eerste rij -->
                <div class="product-row">
                    <button type="button" class="arrow" onclick="scrollProducts('row-one', -1)" aria-label="Vorige kledingstukken">&#8592;</button>

                    <div class="product-container" id="row-one">
                        <?php foreach ($rijEen as $item): ?>
                            <?php $kleur = preg_replace('/[^a-zA-Z0-9_-]/', '', $item["kleur_klasse"] ?? "image-one"); ?>
                            <article class="product-card" data-title="<?= htmlspecialchars(strtolower($item["titel"] ?? "")) ?>">
                                <div class="product-image <?= htmlspecialchars($kleur ?: "image-one") ?>"></div>
                                <h3><?= htmlspecialchars($item["titel"] ?? "") ?></h3>
                                <p>
                                    <?= htmlspecialchars($item["beschrijving"] ?? "") ?>
                                    <?php if (!empty($item["maat"])): ?>
                                        , maat <?= htmlspecialchars($item["maat"]) ?>.
                                    <?php endif; ?>
                                </p>
                                <div class="card-footer">
                                    <span class="condition"><?= htmlspecialchars($item["staat"] ?? "Goede staat") ?></span>
                                    <a href="../kleding/kledingstuk.php?id=<?= (int)($item["kleding_id"] ?? 0) ?>" class="view-button">Bekijken</a>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>

                    <button type="button" class="arrow" onclick="scrollProducts('row-one', 1)" aria-label="Volgende kledingstukken">&#8594;</button>
                </div>

                <!-- Tweede rij -->
                <?php if (!empty($rijTwee)): ?>
                    <div class="product-row">
                        <button type="button" class="arrow" onclick="scrollProducts('row-two', -1)" aria-label="Vorige kledingstukken">&#8592;</button>

                        <div class="product-container" id="row-two">
                            <?php foreach ($rijTwee as $item): ?>
                                <?php $kleur = preg_replace('/[^a-zA-Z0-9_-]/', '', $item["kleur_klasse"] ?? "image-six"); ?>
                                <article class="product-card" data-title="<?= htmlspecialchars(strtolower($item["titel"] ?? "")) ?>">
                                    <div class="product-image <?= htmlspecialchars($kleur ?: "image-six") ?>"></div>
                                    <h3><?= htmlspecialchars($item["titel"] ?? "") ?></h3>
                                    <p>
                                        <?= htmlspecialchars($item["beschrijving"] ?? "") ?>
                                        <?php if (!empty($item["maat"])): ?>
                                            , maat <?= htmlspecialchars($item["maat"]) ?>.
                                        <?php endif; ?>
                                    </p>
                                    <div class="card-footer">
                                        <span class="condition"><?= htmlspecialchars($item["staat"] ?? "Goede staat") ?></span>
                                        <a href="../kleding/kledingstuk.php?id=<?= (int)($item["kleding_id"] ?? 0) ?>" class="view-button">Bekijken</a>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>

                        <button type="button" class="arrow" onclick="scrollProducts('row-two', 1)" aria-label="Volgende kledingstukken">&#8594;</button>
                    </div>
                <?php endif; ?>

            <?php endif; ?>
        </section>

        <section class="about-section" id="about">
            <h2>Over Switch</h2>
            <p>
                Bij Switch geloven we dat kleding een tweede leven verdient.
                Door kleding met elkaar te ruilen, verminderen we verspilling
                en ontdekken we samen nieuwe stijlen.
            </p>
        </section>

        <section class="add-section" id="plaatsen">
            <h2>Heb jij kleding om te ruilen?</h2>
            <p>
                Geef jouw kleding een tweede leven en deel jouw aanbod
                met andere gebruikers.
            </p>
            <a href="../kleding/plaatsen.php" class="hero-button">Plaats een kledingstuk</a>
        </section>
    </main>

    <footer>
        <p>© 2026 Switch - Kledingruilplatform</p>
        <p>Samen maken we kleding duurzamer.</p>
    </footer>

    <script>
        function scrollProducts(rowId, direction) {
            const container = document.getElementById(rowId);
            if (!container) return;

            container.scrollBy({
                left: direction * 350,
                behavior: "smooth"
            });
        }
    </script>
</body>
</html>