document.addEventListener('DOMContentLoaded', function () {
    // Fonction pour vérifier si un élément est dans le viewport
    function isInViewport(element) {
        const rect = element.getBoundingClientRect(); // Obtient les coordonnées de l'élément par rapport à la fenêtre de visualisation
        return (
            // Vérifie si le haut de l'élément est en dessous du bas de la fenêtre
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
            // Vérifie si le bas de l'élément est au-dessus du haut de la fenêtre
            rect.bottom >= 0
        );
    }

    // Fonction pour afficher les éléments lorsqu'on fait défiler la page
    function showElementsOnScroll() {
        // Sélectionne tous les éléments avec les classes 'jeu1' et 'jeu2'
        document.querySelectorAll('.jeu1, .jeu2').forEach(el => {
            if (isInViewport(el)) { // Si l'élément est dans le viewport
                el.classList.add('visible'); // Ajoute la classe 'visible' pour rendre l'élément visible
                el.classList.remove('hidden'); // Supprime la classe 'hidden' si elle est présente
            } else { // Si l'élément n'est pas dans le viewport
                el.classList.remove('visible'); // Supprime la classe 'visible'
                el.classList.add('hidden'); // Ajoute la classe 'hidden' pour cacher l'élément
            }
        });
    }

    // Ajoute un écouteur d'événement pour détecter le défilement de la page et exécuter la fonction showElementsOnScroll
    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Exécute la fonction au chargement initial de la page pour vérifier l'état initial
});
