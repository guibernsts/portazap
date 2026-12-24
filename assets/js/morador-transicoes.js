(() => {
    function navegar(url) {
        document.body.classList.add('resident-page-leaving');
        setTimeout(() => {
            window.location.href = url;
        }, 220);
    }

    window.portariaNavegar = navegar;

    document.querySelectorAll('a[data-transicao]').forEach((link) => {
        link.addEventListener('click', (event) => {
            if (event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) {
                return;
            }
            event.preventDefault();
            navegar(link.href);
        });
    });
})();
