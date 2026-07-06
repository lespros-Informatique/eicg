/**
 * EICG Loader – Préchargement global
 * Affiche un loader haut de gamme pendant le chargement initial,
 * puis le retire proprement une fois la page prête.
 */
(function () {
    'use strict';

    var loader = document.getElementById('eicg-loader');
    if (!loader) return;

    document.body.style.overflow = 'hidden';

    var MIN_DISPLAY = 700;
    var start = Date.now();

    function hideLoader() {
        var elapsed = Date.now() - start;
        var remaining = Math.max(0, MIN_DISPLAY - elapsed);

        setTimeout(function () {
            loader.classList.add('eicg-loader--hidden');

            function remove() {
                if (loader.parentNode) {
                    loader.parentNode.removeChild(loader);
                }
                document.body.style.overflow = '';
            }

            loader.addEventListener('transitionend', remove, { once: true });
            setTimeout(remove, 500);
        }, remaining);
    }

    if (document.readyState === 'complete') {
        hideLoader();
    } else {
        window.addEventListener('load', hideLoader);
    }
})();
