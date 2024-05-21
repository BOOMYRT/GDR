<?php
session_start(); // Démarre une session

include_once "Conn_db.php";

try {
    // Vérifie si l'adresse e-mail existe déjà dans la base de données
    $email = $_POST['email'];
    $query = "SELECT * FROM inscription WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // L'adresse e-mail existe déjà, donc définis un message d'erreur dans la session
        $_SESSION['error_message'] = "ADRESSE MAIL DÉJÀ UTILISÉE !";
        // Redirige l'utilisateur vers la page d'inscription pour afficher le message d'erreur
        header("Location: inscription.php");
        exit(); // S'assurer que le script se termine après la redirection
    } else {
        // L'adresse e-mail est unique, donc continue avec le processus d'inscription
        if(isset($_POST['ok'])){
            $Nom_complet = $_POST['Nom_complet'];
            $username = $_POST['username'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            // Hacher le mot de passe avant de l'insérer dans la base de données
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Préparation de la requête SQL pour l'insertion des données
            $requete = $conn->prepare("INSERT INTO inscription (Nom_complet, username, email, password) VALUES (?, ?, ?, ?)");
            $requete->bind_param("ssss", $Nom_complet, $username, $email, $hashed_password);
            $requete->execute();
            $requete->close();
            
            // Stocker les données dans la session
            $_SESSION['Nom_complet'] = $Nom_complet;
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            $_SESSION['inscription_success'] = true; // Ajout d'une clé pour indiquer une inscription réussie
            $_SESSION['connexion_fail'] = true; // Ajout d'une clé pour indiquer une inscription réussie


            // Redirection vers inscription_reussie.php
            header("Location: inscription_reussie.php");
            exit(); // Assure que le script se termine après la redirection
        }
    }
} catch (Exception $e) {
    echo "Erreur : " . $e->getMessage(); // Affiche l'erreur en cas d'exception
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
