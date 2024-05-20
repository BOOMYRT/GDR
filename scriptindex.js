    // Gestion du bouton 'Voir plus'
    document.getElementById('voir-plus').addEventListener('click', function() {
        var contenuDetaille = document.getElementById('contenu-detaille');
        var nextSection = document.getElementById('next-section');

        // Calcul pour centrer le contenu détaillé dans la fenêtre
        var targetPosition = nextSection.offsetTop - (window.innerHeight / 2) + (contenuDetaille.offsetHeight / 2);

        window.scrollTo({ top: targetPosition, behavior: 'smooth' });
    });

    // Gestion du bouton 'Se connecter'
    document.getElementById('se-connecter').addEventListener('click', function() {
        window.location.href = '/site1/Pages/connexion.php'; 
    });



    



    