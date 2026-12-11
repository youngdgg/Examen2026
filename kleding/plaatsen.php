<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../Database/connect.php';
$conn = $conn ?? $pdo ?? null;

$ingelogdeNaam = $_SESSION["naam"] ?? null;
$accountHref = $ingelogdeNaam ? "../account.php" : "../login/login.php";
$accountTekst = $ingelogdeNaam ?: "Inloggen";

$foutmelding = "";
$waarden = [
    "titel" => "",
    "maat" => "",
    "staat" => "",
    "beschrijving" => "",
    "kleur_klasse" => "image-one",
];

$toegestaneStaten = ["Nieuw", "Als nieuw", "Goede staat", "Gebruikt"];
$toegestaneKleuren = [
    "image-one" => "Lichtblauw",
    "image-two" => "Beige / Zand",
    "image-three" => "Jeansblauw",
    "image-four" => "Grijs",
    "image-five" => "Zachtroze",
    "image-six" => "Saliegroen",
    "image-seven" => "Warm beige",
    "image-eight" => "Donkergrijs",
    "image-nine" => "Blauwgrijs",
];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $waarden["titel"] = trim($_POST["titel"] ?? "");
    $waarden["maat"] = strtoupper(trim($_POST["maat"] ?? ""));
    $waarden["staat"] = trim($_POST["staat"] ?? "");
    $waarden["beschrijving"] = trim($_POST["beschrijving"] ?? "");
    $kleurInvoer = trim($_POST["kleur_klasse"] ?? "image-one");
    $waarden["kleur_klasse"] = array_key_exists($kleurInvoer, $toegestaneKleuren) ? $kleurInvoer : "image-one";

    if ($waarden["titel"] === "") {
        $foutmelding = "Vul de naam of titel van het kledingstuk in.";
    } elseif (mb_strlen($waarden["titel"]) > 120) {
        $foutmelding = "De titel mag maximaal 120 tekens bevatten.";
    } elseif ($waarden["maat"] === "") {
        $foutmelding = "Vul een maat in (bijvoorbeeld S, M, L of 38).";
    } elseif (mb_strlen($waarden["maat"]) > 20) {
        $foutmelding = "De maat mag maximaal 20 tekens bevatten.";
    } elseif (!in_array($waarden["staat"], $toegestaneStaten, true)) {
        $foutmelding = "Kies een geldige staat voor het kledingstuk.";
    } elseif (!($conn instanceof PDO)) {
        $foutmelding = "Databaseverbinding niet beschikbaar.";
    } else {
        $beschrijvingVoorDb = $waarden["beschrijving"] !== ""
            ? $waarden["beschrijving"]
            : "Aangeboden op Switch";

        try {
            $sql = "INSERT INTO kledingstuk (titel, beschrijving, maat, staat, kleur_klasse)
                    VALUES (:titel, :beschrijving, :maat, :staat, :kleur_klasse)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ":titel" => $waarden["titel"],
                ":beschrijving" => $beschrijvingVoorDb,
                ":maat" => $waarden["maat"],
                ":staat" => $waarden["staat"],
                ":kleur_klasse" => $waarden["kleur_klasse"],
            ]);

            header("Location: ../Homepage/homepage.php#kleding");
            exit;
        } catch (PDOException $e) {
            $foutmelding = "Het kledingstuk kon niet worden opgeslagen in de database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kledingstuk plaatsen - Switch</title>
    <link rel="stylesheet" href="plaatsen.css">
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

    <main class="place-main">
        <a href="../Homepage/homepage.php#kleding" class="back-link">← Terug naar overzicht</a>

        <section class="place-card">
            <h1>Kledingstuk plaatsen</h1>
            <p class="intro-text">
                Vul de gegevens van jouw kledingstuk in om het aan te bieden voor ruil.
                Velden met een * zijn verplicht.
            </p>

            <?php if (!$ingelogdeNaam): ?>
                <div class="info-box">
                    Tip: je bent nu niet ingelogd. Je kunt hier alvast een kledingstuk plaatsen, of eerst
                    <a href="../login/login.php">inloggen</a> met je account.
                </div>
            <?php endif; ?>

            <div class="error-box <?= $foutmelding !== "" ? "is-visible" : "" ?>" id="formError" role="alert">
                <?= htmlspecialchars($foutmelding) ?>
            </div>

            <form method="post" action="plaatsen.php" id="placeClothingForm" novalidate>
                <div class="form-group">
                    <label for="titel">Kledingstuk *</label>
                    <input
                        type="text"
                        id="titel"
                        name="titel"
                        maxlength="120"
                        placeholder="Bijv. Rode hoodie of spijkerbroek"
                        value="<?= htmlspecialchars($waarden["titel"]) ?>"
                        required
                    >
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="maat">Maat *</label>
                        <input
                            type="text"
                            id="maat"
                            name="maat"
                            maxlength="20"
                            placeholder="Bijv. S, M, L of 38"
                            value="<?= htmlspecialchars($waarden["maat"]) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="staat">Staat *</label>
                        <select id="staat" name="staat" required>
                            <option value="">-- Kies een staat --</option>
                            <?php foreach ($toegestaneStaten as $staatOptie): ?>
                                <option value="<?= htmlspecialchars($staatOptie) ?>" <?= $waarden["staat"] === $staatOptie ? "selected" : "" ?>>
                                    <?= htmlspecialchars($staatOptie) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kleur_klasse">Kaartkleur</label>
                    <select id="kleur_klasse" name="kleur_klasse">
                        <?php foreach ($toegestaneKleuren as $klasse => $label): ?>
                            <option value="<?= htmlspecialchars($klasse) ?>" <?= $waarden["kleur_klasse"] === $klasse ? "selected" : "" ?>>
                                <?= htmlspecialchars($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="beschrijving">Beschrijving</label>
                    <textarea
                        id="beschrijving"
                        name="beschrijving"
                        rows="4"
                        placeholder="Vertel iets over pasvorm, stof of eventuele details..."
                    ><?= htmlspecialchars($waarden["beschrijving"]) ?></textarea>
                </div>

                <div class="form-actions">
                    <a href="../Homepage/homepage.php#kleding" class="secondary-button">Annuleren</a>
                    <button type="submit" class="primary-button">Kledingstuk opslaan</button>
                </div>
            </form>
        </section>
    </main>

    <footer>
        <p>© 2026 Switch - Kledingruilplatform</p>
    </footer>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const form = document.getElementById("placeClothingForm");
            const titelInput = document.getElementById("titel");
            const maatInput = document.getElementById("maat");
            const staatSelect = document.getElementById("staat");
            const errorBox = document.getElementById("formError");

            if (!form || !titelInput || !maatInput || !staatSelect || !errorBox) return;

            function showError(message, focusElement) {
                errorBox.textContent = message;
                errorBox.classList.add("is-visible");
                if (focusElement) {
                    focusElement.focus();
                }
            }

            function hideError() {
                errorBox.textContent = "";
                errorBox.classList.remove("is-visible");
            }

            form.addEventListener("submit", (event) => {
                hideError();

                const titel = titelInput.value.trim();
                const maat = maatInput.value.trim();
                const staat = staatSelect.value.trim();

                if (!titel) {
                    event.preventDefault();
                    showError("Vul een kledingstuk (titel) in voordat je verdergaat.", titelInput);
                    return;
                }

                if (!maat) {
                    event.preventDefault();
                    showError("Vul de maat van het kledingstuk in.", maatInput);
                    return;
                }

                if (!staat) {
                    event.preventDefault();
                    showError("Selecteer de staat van het kledingstuk.", staatSelect);
                }
            });

            [titelInput, maatInput, staatSelect].forEach((field) => {
                field.addEventListener("input", hideError);
                field.addEventListener("change", hideError);
            });
        });
    </script>
</body>
</html>