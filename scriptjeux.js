document.addEventListener('DOMContentLoaded', function () {
    function isInViewport(element) {
        const rect = element.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight)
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
