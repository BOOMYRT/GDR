<?php
session_start();

if (isset($_SESSION["connexion_success"]) && $_SESSION["connexion_success"] === true) {
    header("Location: /index.php");
    exit();
}

$error_msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = isset($_POST["email"]) && is_string($_POST["email"])
        ? trim($_POST["email"])
        : "";
    $password = isset($_POST["password"]) && is_string($_POST["password"])
        ? $_POST["password"]
        : "";

    if ($email === "" || $password === "") {
        $error_msg = "Veuillez saisir votre adresse e-mail et votre mot de passe.";
    } else {
        try {
            require_once __DIR__ . '/../dev/Conn_DB.php';

            $stmt = $conn->prepare(
                "SELECT id, nom_complet, username, email, password_hash, role FROM comptes WHERE email = ? LIMIT 1"
            );
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $account = $stmt->get_result()->fetch_assoc();

            if ($account && password_verify($password, $account["password_hash"])) {
                session_regenerate_id(true);
                $_SESSION["user_id"] = $account["id"];
                $_SESSION["nom_complet"] = $account["nom_complet"];
                $_SESSION["username"] = $account["username"];
                $_SESSION["email"] = $account["email"];
                $_SESSION["role"] = $account["role"];
                $_SESSION["connexion_success"] = true;
                unset($_SESSION["error_message"]);

                $stmt->close();
                $conn->close();
                header("Location: /index.php");
                exit();
            }

            $error_msg = "Adresse e-mail ou mot de passe incorrect.";
            $stmt->close();
            $conn->close();
        } catch (mysqli_sql_exception $e) {
            error_log("Login database error: " . $e->getMessage());
            $error_msg = "La connexion est momentanément indisponible. Veuillez réessayer.";

            if (isset($conn) && $conn instanceof mysqli) {
                $conn->close();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body class="Connexion_fond">
    <?php include __DIR__ . '/../include/header.php'; ?>

    <section class="connexion">
        <h2>Connexion</h2>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"], ENT_QUOTES, "UTF-8"); ?>" method="POST">
            <label for="email">Email :</label><br>
            <input type="email" placeholder="Entrez votre e-mail :" id="email" name="email" required><br>
            <label for="password">Mot de passe :</label><br>
            <input type="password" placeholder="Entrez votre mot de passe :" id="password" name="password" required><br>
            <input type="submit" value="Se connecter" name="ok">
            <?php if ($error_msg !== "") : ?>
                <div class="error-message"><?php echo htmlspecialchars($error_msg, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>
        </form>
    </section>

    <footer>
        <div class="footer" id="footer">
            <div class="about_us">
                <h2>À propos</h2>
                <p>Retrouvez nous sur nos plateformes :</p>
                <ul class="contact">
                    <li><a href="https://www.instagram.com/Guilde.Des.Rolistes"><i class="fa-brands fa-instagram"></i> Instagram : @Guilde.Des.Rolistes - Suivez-nous pour des mises à jour régulières.</a></li>
                    <li><a href="https://www.twitch.tv/Guilde_Des_Rolistes"><i class="fa-brands fa-twitch"></i> Twitch : Guilde_Des_Rolistes - Rejoignez nos diffusions en direct pour du contenu exclusif.</a></li>
                    <li><a href="https://www.patreon.com/GuildeDesRolistes"><i class="fa-brands fa-patreon"></i> Patreon : GuildeDesRolistes - Soutenez-nous pour un accès privilégié et des avantages exclusifs.</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
