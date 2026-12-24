(() => {
    const retorno = window.PORTARIA_RETORNO_CASAS || '';
    const esperarConclusao = Boolean(window.PORTARIA_INATIVIDADE_ESPERAR_CONCLUSAO);
    let ativo = !esperarConclusao;
    let temporizador = null;
    let intervalo = null;
    const indicador = document.createElement('div');
    indicador.className = 'locker-timeout d-none';
    const icone = document.createElement('i');
    icone.className = 'bi bi-clock';
    const texto = document.createTextNode(' Voltando às casas em ');
    const destaque = document.createElement('strong');
    const segundosTexto = document.createElement('span');
    segundosTexto.textContent = '60';
    destaque.appendChild(segundosTexto);
    destaque.appendChild(document.createTextNode('s'));
    indicador.appendChild(icone);
    indicador.appendChild(texto);
    indicador.appendChild(destaque);
    const conteudo = document.querySelector('.locker-content');
    if (conteudo) {
        conteudo.appendChild(indicador);
    }

    function voltarParaCasas() {
        if (retorno !== '') {
            location.replace(retorno);
        }
    }

    function agendarRetorno() {
        if (!ativo) {
            return;
        }
        if (temporizador !== null) {
            clearTimeout(temporizador);
        }
        if (intervalo !== null) {
            clearInterval(intervalo);
        }
        let segundos = 60;
        segundosTexto.textContent = String(segundos);
        indicador.classList.remove('d-none');
        intervalo = setInterval(() => {
            segundos--;
            segundosTexto.textContent = String(Math.max(0, segundos));
        }, 1000);
        temporizador = setTimeout(voltarParaCasas, 60000);
    }

    ['pointerdown', 'touchstart', 'keydown'].forEach((evento) => {
        document.addEventListener(evento, agendarRetorno, {passive: true});
    });

    if (esperarConclusao) {
        const botaoVoltar = document.querySelector('#voltar');
        const verificarConclusao = () => {
            if (botaoVoltar && !botaoVoltar.classList.contains('d-none')) {
                ativo = true;
                agendarRetorno();
            }
        };
        if (botaoVoltar) {
            new MutationObserver(verificarConclusao).observe(botaoVoltar, {attributes: true, attributeFilter: ['class']});
            verificarConclusao();
        }
    } else {
        agendarRetorno();
    }
})();
