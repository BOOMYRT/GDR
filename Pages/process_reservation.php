<?php
// Vérification si les données du formulaire ont été soumises
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification si tous les champs requis ont été remplis
    if (isset($_POST["user_id"]) && isset($_POST["slot_id"]) && isset($_POST["game_id"]) && isset($_POST["guests"])) {
        // Récupération des données du formulaire
        $user_id = $_POST["user_id"];
        $slot_id = $_POST["slot_id"];
        $game_id = $_POST["game_id"];
        $guests = $_POST["guests"];

        // Connexion à la base de données
        include_once "Conn_db.php";

        // Vérification de la connexion à la base de données
        if ($conn->connect_error) {
            die("La connexion à la base de données a échoué: " . $conn->connect_error);
        }

        // Préparation de la requête SQL pour l'insertion des données de réservation
        $query = "INSERT INTO reservations (user_id, slot_id, game_id, guests) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);

        // Liaison des valeurs des paramètres avec la requête préparée
        $stmt->bind_param("iiii", $user_id, $slot_id, $game_id, $guests);

        // Exécution de la requête
        if ($stmt->execute()) {
            // Réservation réussie
            echo "<div class='success-msg'>Réservation effectuée avec succès!</div>";
        } else {
            // Erreur lors de la réservation
            echo "<div class='error-msg'>Erreur lors de la réservation. Veuillez réessayer.</div>";
        }

        // Fermeture de la connexion à la base de données et du statement
        $stmt->close();
        $conn->close();
    } else {
        // Tous les champs requis n'ont pas été remplis
        echo "<div class='error-msg'>Veuillez remplir tous les champs du formulaire.</div>";
    }
} else {
    // La méthode de requête n'est pas POST
    echo "<div class='error-msg'>Méthode de requête invalide.</div>";
}
?>
