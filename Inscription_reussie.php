<?php
// Connexion à la base de données
$servername = "localhost"; // Adresse du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = "root"; // Mot de passe MySQL
$dbname = "GDR_DATABASE"; // Nom de la base de données

// Créer une connexion
$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Récupérer les données du formulaire
$firstname = $_POST['firstname']; // Prénom de l'utilisateur
$lastname = $_POST['lastname']; // Nom de famille de l'utilisateur
$email = $_POST['email']; // Adresse email de l'utilisateur
$password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hachage sécurisé du mot de passe
$gender = $_POST['gender']; // Genre de l'utilisateur

// Préparer et exécuter la requête SQL pour insérer les données dans la base de données
$sql = "INSERT INTO utilisateurs (firstname, lastname, email, password, gender) VALUES ('$firstname', '$lastname', '$email', '$password', '$gender')";

if ($conn->query($sql) === TRUE) {
    // Enregistrement réussi
    $response = array(
        'success' => true, // Indique si l'inscription a réussi
        'message' => 'Inscription réussie' // Message de succès
    );
} else {
    // Erreur lors de l'enregistrement
    $response = array(
        'success' => false, // Indique si l'inscription a échoué
        'message' => 'Erreur lors de l\'inscription: ' . $conn->error // Message d'erreur
    );
}

// Fermer la connexion
$conn->close();

// Renvoyer une réponse JSON
header('Content-Type: application/json'); // Définit le type de contenu comme JSON
echo json_encode($response); // Convertit le tableau en JSON et l'envoie en réponse
?>
