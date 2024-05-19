<?php
include_once "Conn_db.php";

// Déclaration et initialisation de la variable $error_msg
$error_msg = "";

session_start(); // Démarre une session

// Récupération des données du formulaire et Validation des données
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    if ($email != "" && $password != "") {
        $query = "SELECT * FROM inscription WHERE email = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            // Utilisateur trouvé
            $user = $result->fetch_assoc();
            $hashed_password = $user['password'];

            // Vérification du mot de passe
            if (password_verify($password, $hashed_password)) {
                // Mot de passe vérifié
                echo "Vous êtes connecté !";
                // Redirection vers la page d'accueil après une connexion réussie
                header("Location:./../index.php");
                exit(); // Assure que le script se termine après la redirection
            } else {
                $error_msg = "Email ou mot de passe incorrect !";
            }
        } else {
            $error_msg = "Email ou mot de passe incorrect !";
        }

        $stmt->close();
    }
}

// Affichage du message d'erreur
if (!empty($error_msg)) {
    echo "<p>$error_msg</p>";
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
