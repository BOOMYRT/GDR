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
                $_SESSION['inscription_success'] = true; // Ajout d'une clé pour indiquer une inscription réussie
                unset($_SESSION['inscription_failed']);
                header("Location:./Connexion.php");
                exit(); // Assure que le script se termine après la redirection
            } else { $_SESSION['inscription_failed'] = true;
                unset($_SESSION['inscription_success']);
                $error_msg = "Email ou mot de passe incorrect !";
            }
        } else {
            $error_msg = "Email ou mot de passe incorrect !";
        }

        $stmt->close();
    }
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
