<?php
include_once "Conn_db.php";

// Déclaration et initialisation de la variable $error_msg
$error_msg = "";

// Récupération des données du formulaire et Validation des données
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];
    if ($email != "" && $password != "") {
        $req = $conn->query("SELECT * FROM inscription WHERE email = '$email' AND password = '$password' ");
        if ($req) {
            // Vérifie si des lignes ont été retournées
            if ($req->num_rows > 0) {
                // Utilise une boucle pour parcourir les résultats
                while ($row = $req->fetch_assoc()) {
                    // Traite chaque ligne ici (ce code dépend de votre structure de base de données)
                    echo "Vous êtes connecté !";
                    // Redirection vers la page d'accueil après une connexion réussie
                    header("Location:./../index.php");
                    exit(); // Assure que le script se termine après la redirection
                }
            } else {
                $error_msg = "Email ou Password incorrect !";
            }
        } else {
            // Gérer l'erreur si la requête échoue
            $error_msg = "Erreur lors de l'exécution de la requête.";
        }
    }
}
// Fermeture de la connexion à la base de données
$conn->close();
?>
