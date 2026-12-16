<?php
session_start(); // Démarrage de la session

// Vérification si les données du formulaire ont été soumises
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérification si tous les champs requis ont été remplis
    if (isset($_POST["user_id"], $_POST["slot_id"], $_POST["game_id"], $_POST["guests"])) {
        // Récupération des données du formulaire
        $user_id = $_POST["user_id"];
        $slot_id = $_POST["slot_id"];
        $game_id = $_POST["game_id"];
        $guests = $_POST["guests"];

        // Connexion à la base de données
        include_once __DIR__ . '/../dev/Conn_DB.php';

        // Vérification de la disponibilité du créneau
        $query = "SELECT available FROM slots WHERE id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $slot_id);
        $stmt->execute();
        $stmt->bind_result($available);
        $stmt->fetch();
        $stmt->close();

        if ($available) {
            // Préparation de la requête SQL pour l'insertion des données de réservation
            $query = "INSERT INTO reservations (user_id, slot_id, game_id, guests) VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iiii", $user_id, $slot_id, $game_id, $guests);

            // Exécution de la requête
            if ($stmt->execute()) {
                // Marquer le créneau sélectionné comme réservé
                $update_query = "UPDATE slots SET available = false WHERE id = ?";
                $update_stmt = $conn->prepare($update_query);
                $update_stmt->bind_param("i", $slot_id);
                $update_stmt->execute();
                $update_stmt->close();

                // Réservation réussie
                echo "<div class='success-msg'>Réservation effectuée avec succès!</div>";
                // Marquer la réservation comme réussie en utilisant une variable de session
                $_SESSION['reservation_success'] = true;
            } else {
                // Erreur lors de la réservation
                echo "<div class='error-msg'>Erreur lors de la réservation. Veuillez réessayer.</div>";
                // Marquer la réservation comme échouée
                $_SESSION['reservation_success'] = false;
            }

            // Fermeture du statement
            $stmt->close();
        } else {
            // Créneau non disponible
            echo "<div class='error-msg'>Le créneau sélectionné n'est plus disponible. Veuillez en choisir un autre.</div>";
            // Marquer la réservation comme échouée
            $_SESSION['reservation_success'] = false;
        }

        // Fermeture de la connexion à la base de données
        $conn->close();
    } else {
        // Tous les champs requis n'ont pas été remplis
        echo "<div class='error-msg'>Veuillez remplir tous les champs du formulaire.</div>";
        // Marquer la réservation comme échouée
        $_SESSION['reservation_success'] = false;
    }
} else {
    // La méthode de requête n'est pas POST
    echo "<div class='error-msg'>Méthode de requête invalide.</div>";
    // Marquer la réservation comme échouée
    $_SESSION['reservation_success'] = false;
}

// Rediriger vers la page de réservation avec un message de confirmation ou d'erreur
header("Location: /reservations.php");
exit(); // Assure que le script se termine après la redirection
?>
