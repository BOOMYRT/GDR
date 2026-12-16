<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST"
    || !isset($_POST["Nom_complet"], $_POST["username"], $_POST["email"], $_POST["password"])
    || !is_string($_POST["Nom_complet"])
    || !is_string($_POST["username"])
    || !is_string($_POST["email"])
    || !is_string($_POST["password"])) {
    $_SESSION["error_message"] = "Veuillez remplir tous les champs.";
    header("Location: /Inscription.php");
    exit();
}

$nomComplet = trim($_POST["Nom_complet"]);
$username = trim($_POST["username"]);
$email = trim($_POST["email"]);
$password = $_POST["password"];

if ($nomComplet === "" || $username === "" || $password === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["error_message"] = "Veuillez saisir des informations valides.";
    header("Location: /Inscription.php");
    exit();
}

try {
    require_once __DIR__ . '/../dev/Conn_DB.php';

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $role = "joueur";
    $stmt = $conn->prepare(
        "INSERT INTO comptes (nom_complet, username, email, password_hash, role) VALUES (?, ?, ?, ?, ?)"
    );
    $stmt->bind_param("sssss", $nomComplet, $username, $email, $passwordHash, $role);
    $stmt->execute();

    session_regenerate_id(true);
    $_SESSION["user_id"] = $conn->insert_id;
    $_SESSION["nom_complet"] = $nomComplet;
    $_SESSION["username"] = $username;
    $_SESSION["email"] = $email;
    $_SESSION["role"] = $role;
    $_SESSION["connexion_success"] = true;
    unset($_SESSION["error_message"]);

    $stmt->close();
    $conn->close();
    header("Location: /Inscription_reussie.php");
    exit();
} catch (mysqli_sql_exception $e) {
    error_log("Inscription database error: " . $e->getMessage());
    $_SESSION["error_message"] = $e->getCode() === 1062
        ? "Cette adresse e-mail ou ce nom d'utilisateur est déjà utilisé."
        : "L'inscription est momentanément indisponible. Veuillez réessayer.";

    if (isset($conn) && $conn instanceof mysqli) {
        $conn->close();
    }

    header("Location: /Inscription.php");
    exit();
}
?>
