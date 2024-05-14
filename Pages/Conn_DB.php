<?php

// Connexion à la base de données
$servername = "localhost"; // Adresse du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = "root_site"; // Mot de passe MySQL
$dbname = "site_web"; // Nom de la base de données

$conn_success = false; // Variable pour indiquer si la connexion à la base de données a réussi

        try {
            // Créer une connexion en utilisant mysqli
            $conn = new mysqli($servername, $username, $password, $dbname);
            // Activer le mode d'exception pour les erreurs
            mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
            $conn_success = true; // Mettre à true si la connexion réussit
            echo "Connexion réussie !";
        } catch(mysqliException $e){
            echo "Erreur : ".$e->getMessage(); 
        }
    
?>


