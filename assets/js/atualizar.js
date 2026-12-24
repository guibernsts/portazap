(() => {
    const botao = document.querySelector('.locker-refresh, .refresh-button');
    if (!botao) {
        return;
    }

    let atualizando = false;

    function forcarAtualizacao() {
        if (atualizando) {
            return;
        }
        atualizando = true;
        botao.classList.add('is-refreshing');

        const url = new URL(location.href);
        url.searchParams.set('atualizar', String(Date.now()));
        window.location.href = url.href;

        setTimeout(() => {
            window.location.reload();
        }, 1200);
    }

    botao.addEventListener('click', (evento) => {
        evento.preventDefault();
        evento.stopImmediatePropagation();
        forcarAtualizacao();
    }, true);
})();
