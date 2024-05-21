document.addEventListener('DOMContentLoaded', function () {
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.bottom >= 0
        );
    }

    function showElementsOnScroll() {
        document.querySelectorAll('.jeu1, .jeu2').forEach(el => {
            if (isInViewport(el)) {
                el.classList.add('visible');
                el.classList.remove('hidden');
            } else {
                el.classList.remove('visible');
                el.classList.add('hidden');
            }
        });
    }

    window.addEventListener('scroll', showElementsOnScroll);
    showElementsOnScroll(); // Pour vérifier l'état initial lors du chargement de la page
});
