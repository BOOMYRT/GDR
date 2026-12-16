<?php
session_start();
include_once __DIR__ . '/../dev/Conn_DB.php';

// Vérification de la connexion à la base de données
if ($conn->connect_error) {
    die("La connexion à la base de données a échoué: " . $conn->connect_error);
}

// Récupérer les créneaux horaires disponibles depuis la base de données
$time_slots = [];
$query = "SELECT * FROM slots WHERE available = true";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    $time_slots = $result->fetch_all(MYSQLI_ASSOC);
}

// Récupérer les noms des jeux depuis la base de données
$gamesResult = [];
$query = "SELECT nom_jeu FROM games";
$result = $conn->query($query);
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $gamesResult[] = $row;
    }
}

// Fermeture de la connexion à la base de données
$conn->close();
?>


<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Réservations</title>
        <link rel="stylesheet" href="/css/style.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"> 

    <?php include __DIR__ . '/../include/header.php'; ?>

    </head>

    <body class="reservation_fond">
        <div class="reservation-form">
            <section class="reservation">
                <h2>Réserver un créneau</h2>
                <?php if (!empty($time_slots)) : ?>
                    <form action="/process_reservation.php" method="POST" class="reservation-form">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email" required><br>

                        <label for="slot_id">Créneau:</label>
                        <select id="slot_id" name="slot_id" required>
                            <?php foreach ($time_slots as $slot) : ?>
                                <option value="<?php echo $slot['id']; ?>">
                                    <?php echo $slot['start_time'] . " - " . $slot['end_time']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>

                        <label for="game_id">Jeu:</label>
                        <select id="game_id" name="game_id" required>
                            <?php foreach ($gamesResult as $game) : ?>
                                <option value="<?php echo $game['nom_jeu']; ?>">
                                    <?php echo $game['nom_jeu']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select><br>
                        
                        <label for="guests">Nombre d'invités:</label>
                        <input type="number" id="guests" name="guests" required><br>

                        <button type="submit">Réserver</button>
                    </form>
                <?php else : ?>
                    <div class='error-msg'>Aucun créneau disponible pour le moment.</div>
                <?php endif; ?>
            </section>
        </div>
    </body>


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

</html>
