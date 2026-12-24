(async () => {
    const lista = document.querySelector('#casas');
    const erro = document.querySelector('#erro');
    const chave = window.PORTARIA_CHAVE || '';
    const modalElemento = document.querySelector('#morador-indisponivel');
    const modalTitulo = document.querySelector('#titulo-indisponivel');
    const modalIndisponivel = new bootstrap.Modal(modalElemento);

    function criarCasa(casa) {
        const disponivel = Number(casa.disponivel) === 1;
        const conectados = Number(casa.conectados) || 0;
        const link = document.createElement('a');
        link.className = 'locker-choice delivery-house-choice';

        const icone = document.createElement('span');
        icone.className = 'locker-choice-icon';
        const desenho = document.createElement('i');
        desenho.className = 'bi bi-house-door-fill';
        desenho.setAttribute('aria-hidden', 'true');
        icone.appendChild(desenho);

        const conteudo = document.createElement('span');
        conteudo.className = 'delivery-house-copy';
        const nome = document.createElement('strong');
        nome.textContent = casa.nome;
        const situacao = document.createElement('small');
        situacao.className = disponivel ? 'is-available' : 'is-unavailable';
        if (conectados > 0) {
            situacao.textContent = conectados + (conectados === 1 ? ' morador conectado' : ' moradores conectados');
        } else if (disponivel) {
            situacao.textContent = 'Disponível por WhatsApp';
        } else {
            situacao.textContent = 'Morador indisponível';
        }
        conteudo.appendChild(nome);
        conteudo.appendChild(situacao);

        const seta = document.createElement('i');
        seta.className = 'bi bi-chevron-right locker-choice-arrow';
        seta.setAttribute('aria-hidden', 'true');

        link.appendChild(icone);
        link.appendChild(conteudo);
        link.appendChild(seta);

        if (disponivel) {
            link.href = '/apps/portaria/entregador/chamar.php?chave=' + encodeURIComponent(chave) + '&casa=' + encodeURIComponent(casa.id);
        } else {
            link.href = '#';
            link.classList.add('is-disabled');
            link.onclick = (evento) => {
                evento.preventDefault();
                modalTitulo.textContent = casa.nome + ' indisponível';
                modalIndisponivel.show();
            };
        }
        return link;
    }

    try {
        const resposta = await fetch('/apps/portaria/api/casas.php?chave=' + encodeURIComponent(chave), {
            credentials: 'same-origin',
            cache: 'no-store'
        });
        const dados = await resposta.json();
        if (!dados.ok) {
            throw new Error(dados.erro);
        }
        if (!dados.casas.length) {
            lista.textContent = 'Nenhuma residência disponível.';
            return;
        }
        dados.casas.forEach((casa) => lista.appendChild(criarCasa(casa)));
    } catch (falha) {
        erro.textContent = falha.message || 'Não foi possível carregar as residências.';
        erro.classList.remove('d-none');
    }
})();
