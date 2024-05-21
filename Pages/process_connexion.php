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
                $_SESSION['connexion_success'] = true; // Ajout d'une clé pour indiquer une inscription réussie
                unset($_SESSION['connexion_fail']); ?>
                <section class="Connexion_Reussie">
                    <!-- Message de confirmation -->
                    <h2>Connexion Réussie</h2>
                        <!-- Affichage du message de succès -->
                        <div class="success-message">
                            Votre Connexion a été réussie !
                        </div>
                </section>
                    
                    <!-- Script JavaScript pour afficher le message de succès pendant quelques secondes et rediriger -->
                    <script>
                            // Afficher le message de succès
                            document.querySelector('.success-message').style.display = 'block';
                            // Rediriger après (5) secondes
                            setTimeout(function() {
                                window.location.href = "./../index.php";
                            }, 5000);
                    </script>
                <?php 
                exit(); // Assure que le script se termine après la redirection
            } else { $_SESSION['connexion_fail'] = true;
                unset($_SESSION['connexion_success']);?>
                <section class="Connexion_nonReussie">
                    <!-- Message d'échec' -->
                    <h2>Connexion Echoué</h2>
                    <!-- Affichage du motif de l'échec -->
                    <div class="failed-message">
                        Email ou mot de passe incorrect !
                    </div>
                </section>
                <?php
                exit(); // Assure que le script se termine après la redirection
            }
        } 
        $stmt->close();
    }
}

// Fermeture de la connexion à la base de données
$conn->close();
?>
