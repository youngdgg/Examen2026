<?php

session_start();

require_once __DIR__ . '/../Database/connect.php';

// Support connection files that expose the PDO instance as $pdo.
$conn = $conn ?? $pdo ?? null;

$error = "";
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = strtolower(trim($_POST["email"] ?? ""));
    $wachtwoord = $_POST["wachtwoord"] ?? "";

    if (empty($email) || empty($wachtwoord)) {
        $error = "Vul je e-mailadres en wachtwoord in.";
    } elseif (!($conn instanceof PDO)) {
        $error = "Databaseverbinding niet beschikbaar.";
    } else {

        try {
            $sql = "SELECT gebruiker_id, naam, email, wachtwoord
                    FROM gebruiker
                    WHERE email = :email
                    LIMIT 1";

            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':email' => $email
            ]);

            $gebruiker = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($gebruiker && password_verify($wachtwoord, $gebruiker["wachtwoord"])) {

                session_regenerate_id(true);

                $_SESSION["gebruiker_id"] = $gebruiker["gebruiker_id"];
                $_SESSION["naam"] = $gebruiker["naam"];

                header("Location: index.php");
                exit;

            } else {
                $error = "E-mailadres of wachtwoord is onjuist.";
            }

        } catch (PDOException $e) {
            $error = "Er is iets misgegaan. Probeer het later opnieuw.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Inloggen - Switch</title>

    <link rel="stylesheet" href="login.css">
    </head>

     <body>

    <header class="navbar">
    <a href="../Homepage/homepage.html" class="logo">Switch</a>

    <a href="../Homepage/homepage.html" class="back-link">
        ← Terug naar homepage
    </a>
    </header>


    <main class="login-container">

        <div class="login-box">

            <div class="login-header">
                <h1>Welkom terug!</h1>

                <p>
                    Log in op je Switch account
                    en ontdek welke kledingstukken beschikbaar zijn.
                </p>
            </div>


            <?php if (!empty($error)): ?>
                <div class="error-message">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>


            <form method="POST" action="login.php">

                <div class="form-group">
                    <label for="email">E-mailadres</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="naam@example.com"
                        value="<?= htmlspecialchars($email) ?>"
                        required
                    >
                </div>


                <div class="form-group">
                    <label for="wachtwoord">Wachtwoord</label>

                    <div class="password-container">

                        <input
                            type="password"
                            id="wachtwoord"
                            name="wachtwoord"
                            placeholder="Vul je wachtwoord in"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            Tonen
                        </button>

                    </div>
                </div>


                <button type="submit" class="login-button">
                    Inloggen
                </button>

            </form>


            <div class="register-link">
                <p>
                    Nog geen account?
                    <a href="register.php">Maak een account aan</a>
                </p>
            </div>

        </div>

    </main>


    <footer>
        <p>© 2026 Switch - Kledingruilplatform</p>
    </footer>


    <script>
        function togglePassword() {

            const password = document.getElementById("wachtwoord");
            const button = document.querySelector(".show-password");

            if (password.type === "password") {
                password.type = "text";
                button.textContent = "Verbergen";
            } else {
                password.type = "password";
                button.textContent = "Tonen";
            }
        }
    </script>

</body>
</html>