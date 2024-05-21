<?php
// Connect to the database
include_once "Conn_db.php";

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


// Fetch available slots
$query = "SELECT * FROM slots WHERE available = 1";
$result = $conn->query($query);
$slots = $result->fetch_all(MYSQLI_ASSOC);

// Fetch games
$query = "SELECT * FROM games";
$result = $conn->query($query);
$games = $result->fetch_all(MYSQLI_ASSOC);

$conn->close();
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Réservation</title>
    <link rel="stylesheet" href="./../css/style.css">
</head>
<body class='reservation_fond' >

     
    <section class="header">
        <!-- Inclusion du fichier header.php -->
        <?php include 'header.php'; ?>
    </section>
    
    <div class="main">
        <form class="resevation-form" action="reservation_process.php" method="post">
            <label for="user_id">Email</label>
            <input class="input" type="text" id="user_id" name="user_id" placeholder="Entrez votre email" required>
    
            <label for="slot_id">CRENEAU</label>
            <select class="input" id="slot_id" name="slot_id" required>
                <?php
                // Fetch available slots from the database
                foreach ($slots as $slot) {
                    echo "<option value='" . $slot['id'] . "'>" . $slot['slot_time'] . "</option>";
                }
                ?>
            </select>
    
            <label for="game_id">JEU</label>
            <select class="input" id="game_id" name="game_id" required>
                <?php
                // Fetch games from the database
                foreach ($games as $game) {
                    echo "<option value='" . $game['id'] . "'>" . $game['name'] . "</option>";
                }
                ?>
            </select>
    
            <label for="guests">INVITES</label>
            <input class="input" type="number" id="guests" name="guests" placeholder="Enter number of guests" required>
    
            <button type="submit">Reserve</button>
        </form>
    </div>
    
    
    <footer>
        <div class="footer">
            <div class="about_us">
                <h2>À propos</h2>
                <p>Retrouvez nous sur nos plateformes :</p>
                <ul class="contact">
                    <li><a href="https://www.instagram.com/Guilde.Des.Rolistes"><i class="fa-brands fa-instagram"></i> Instagram : @Guilde.Des.Rolistes</a></li>
                    <li><a href="https://www.twitch.tv/Guilde_Des_Rolistes"><i class="fa-brands fa-twitch"></i> Twitch : Guilde_Des_Rolistes</a></li>
                    <li><a href="https://www.patreon.com/GuildeDesRolistes"><i class="fa-brands fa-patreon"></i> Patreon : GuildeDesRolistes</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
