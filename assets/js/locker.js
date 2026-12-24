(() => {
    const chave = window.PORTARIA_CHAVE || new URLSearchParams(location.search).get('chave') || '';
    const etapas = {
        casas: document.querySelector('#etapa-casas'),
        lockers: document.querySelector('#etapa-lockers'),
        confirmacao: document.querySelector('#etapa-confirmacao'),
        sucesso: document.querySelector('#etapa-sucesso')
    };
    const casas = document.querySelector('#casas');
    const lockers = document.querySelector('#lockers');
    const retorno = document.querySelector('#retorno');
    const confirmar = document.querySelector('#confirmar');
    const codigoEntregaCard = document.querySelector('#codigo-entrega-card');
    const codigoEntregaValor = document.querySelector('#codigo-entrega-valor');
    const contadorRetorno = document.querySelector('#contador-retorno');
    const segundosRetorno = contadorRetorno.querySelector('span');
    let csrf = '';
    let exigirLocalizacao = false;
    let casaSelecionada = null;
    let lockerSelecionado = null;
    let temporizadorRetorno = null;
    let intervaloRetorno = null;

    function mostrarEtapa(nome) {
        Object.keys(etapas).forEach((etapa) => {
            etapas[etapa].classList.toggle('d-none', etapa !== nome);
        });
        retorno.classList.add('d-none');
        if (temporizadorRetorno !== null) {
            clearTimeout(temporizadorRetorno);
            temporizadorRetorno = null;
        }
        if (intervaloRetorno !== null) {
            clearInterval(intervaloRetorno);
            intervaloRetorno = null;
        }
        if (nome !== 'casas') {
            let segundos = 60;
            segundosRetorno.textContent = String(segundos);
            contadorRetorno.classList.remove('d-none');
            intervaloRetorno = setInterval(() => {
                segundos--;
                segundosRetorno.textContent = String(Math.max(0, segundos));
            }, 1000);
            temporizadorRetorno = setTimeout(voltarParaCasas, 60000);
        } else {
            contadorRetorno.classList.add('d-none');
        }
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    function mostrarErro(mensagem) {
        retorno.textContent = mensagem;
        retorno.classList.remove('d-none');
    }

    function criarBotao(item, tipo, aoClicar) {
        const botao = document.createElement('button');
        botao.type = 'button';
        botao.className = 'locker-choice';
        const disponivel = tipo !== 'locker' || Number(item.disponivel) === 1;
        if (!disponivel) {
            botao.classList.add('is-occupied');
            botao.disabled = true;
        }

        const icone = document.createElement('span');
        icone.className = 'locker-choice-icon';
        const desenho = document.createElement('i');
        desenho.className = tipo === 'casa' ? 'bi bi-house-door-fill' : (disponivel ? 'bi bi-box-seam-fill' : 'bi bi-lock-fill');
        desenho.setAttribute('aria-hidden', 'true');
        icone.appendChild(desenho);

        const nome = document.createElement('span');
        nome.className = 'locker-choice-label';
        nome.textContent = item.nome;

        const seta = document.createElement('i');
        seta.className = 'bi bi-chevron-right locker-choice-arrow';
        seta.setAttribute('aria-hidden', 'true');

        botao.appendChild(icone);
        botao.appendChild(nome);
        if (disponivel) {
            botao.appendChild(seta);
            botao.onclick = () => aoClicar(item);
        } else {
            const status = document.createElement('span');
            status.className = 'locker-choice-status';
            status.textContent = 'OCUPADO';
            botao.appendChild(status);
        }
        return botao;
    }

    async function atualizarLockers() {
        const resposta = await fetch('/apps/portaria/api/lockers.php?chave=' + encodeURIComponent(chave) + '&atualizar=' + Date.now(), {cache: 'no-store'});
        const dados = await resposta.json();
        if (!dados.ok) {
            throw new Error(dados.erro);
        }
        lockers.textContent = '';
        dados.lockers.forEach((locker) => lockers.appendChild(criarBotao(locker, 'locker', selecionarLocker)));
        if (!dados.lockers.length) {
            mostrarErro('Nenhum locker disponível.');
        }
    }

    function obterLocalizacao() {
        return new Promise((resolve, reject) => {
            if (!navigator.geolocation) {
                reject(new Error('Este aparelho não oferece acesso à localização.'));
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (posicao) => resolve({
                    latitude: posicao.coords.latitude,
                    longitude: posicao.coords.longitude,
                    precisao: posicao.coords.accuracy
                }),
                () => reject(new Error('Permita o acesso à sua localização para registrar a entrega.')),
                {enableHighAccuracy: true, timeout: 10000, maximumAge: 0}
            );
        });
    }

    async function selecionarCasa(casa) {
        casaSelecionada = casa;
        document.querySelector('#casa-selecionada').textContent = casa.nome + ': escolha o locker';
        codigoEntregaCard.classList.add('is-loading');
        codigoEntregaCard.classList.remove('has-code');
        codigoEntregaValor.textContent = 'Consultando...';
        mostrarEtapa('lockers');
        try {
            const resposta = await fetch('/apps/portaria/api/codigo-entrega-publico.php?id_casa=' + encodeURIComponent(casa.id) + '&chave=' + encodeURIComponent(chave), {cache: 'no-store'});
            const dados = await resposta.json();
            if (!dados.ok) {
                throw new Error(dados.erro);
            }
            if (!casaSelecionada || String(casaSelecionada.id) !== String(casa.id)) {
                return;
            }
            codigoEntregaValor.textContent = dados.codigo || 'Nenhum código informado';
            codigoEntregaCard.classList.toggle('has-code', Boolean(dados.codigo));
        } catch (erro) {
            codigoEntregaValor.textContent = 'Não foi possível consultar';
        }
        codigoEntregaCard.classList.remove('is-loading');
    }

    function selecionarLocker(locker) {
        lockerSelecionado = locker;
        document.querySelector('#locker-selecionado').textContent = locker.nome;
        document.querySelector('#entrega-selecionada').textContent = 'Entrega para ' + casaSelecionada.nome;
        mostrarEtapa('confirmacao');
    }

    function voltarParaCasas() {
        if (temporizadorRetorno !== null) {
            clearTimeout(temporizadorRetorno);
            temporizadorRetorno = null;
        }
        casaSelecionada = null;
        lockerSelecionado = null;
        codigoEntregaValor.textContent = 'Consultando...';
        codigoEntregaCard.classList.remove('has-code', 'is-loading');
        mostrarEtapa('casas');
        atualizarLockers().catch((erro) => mostrarErro(erro.message || 'Não foi possível atualizar os lockers.'));
    }

    async function carregar() {
        try {
            const opcoes = {cache: 'no-store'};
            const respostas = await Promise.all([
                fetch('/apps/portaria/api/casas.php?chave=' + encodeURIComponent(chave), opcoes),
                fetch('/apps/portaria/api/lockers.php?chave=' + encodeURIComponent(chave), opcoes)
            ]);
            const dados = await Promise.all([respostas[0].json(), respostas[1].json()]);
            if (!dados[0].ok || !dados[1].ok) {
                throw new Error(dados[0].erro || dados[1].erro);
            }
            csrf = dados[0].csrf;
            exigirLocalizacao = Boolean(dados[0].exigir_localizacao);
            dados[0].casas.forEach((casa) => casas.appendChild(criarBotao(casa, 'casa', selecionarCasa)));
            dados[1].lockers.forEach((locker) => lockers.appendChild(criarBotao(locker, 'locker', selecionarLocker)));
            if (!dados[0].casas.length) {
                mostrarErro('Nenhuma residência disponível.');
            }
            if (!dados[1].lockers.length) {
                mostrarErro('Nenhum locker disponível.');
            }
        } catch (erro) {
            mostrarErro(erro.message || 'Não foi possível carregar os dados.');
        }
    }

    document.querySelector('#voltar-casas').onclick = () => mostrarEtapa('casas');
    document.querySelector('#voltar-lockers').onclick = () => mostrarEtapa('lockers');
    document.querySelector('#nova-entrega').onclick = voltarParaCasas;

    confirmar.onclick = async () => {
        confirmar.disabled = true;
        try {
            const localizacao = exigirLocalizacao ? await obterLocalizacao() : {};
            const resposta = await fetch('/apps/portaria/api/registrar-locker-direto.php', {
                method: 'POST',
                cache: 'no-store',
                headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf},
                body: JSON.stringify({
                    id_casa: casaSelecionada.id,
                    id_locker: lockerSelecionado.id,
                    chave,
                    ...localizacao
                })
            });
            const dados = await resposta.json();
            if (!dados.ok) {
                if (resposta.status === 409) {
                    lockerSelecionado = null;
                    await atualizarLockers();
                    mostrarEtapa('lockers');
                }
                throw new Error(dados.erro);
            }
            document.querySelector('#mensagem-sucesso').textContent = casaSelecionada.nome + ' foi avisada da entrega no ' + dados.locker + '.';
            mostrarEtapa('sucesso');
        } catch (erro) {
            mostrarErro(erro.message || 'Não foi possível registrar a entrega.');
        }
        confirmar.disabled = false;
    };

    carregar();
})();
