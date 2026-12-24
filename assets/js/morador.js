const portariaAbrirNotificacao = event => {
    if (event.data && event.data.type === 'OPEN_CALL' && event.data.url) {
        window.location.href = event.data.url;
    }
};

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.addEventListener('message', portariaAbrirNotificacao);
    navigator.serviceWorker.register('../service-worker.js?v=5', {scope: '../'})
        .then(registration => registration.update())
        .catch(() => {});
}

document.querySelector('.refresh-button')?.addEventListener('click', event => {
    event.preventDefault();
    event.stopImmediatePropagation();
    window.location.reload();
}, true);

(async () => {
    const houses = document.querySelector('#casas');
    const button = document.querySelector('#ativar');
    const message = document.querySelector('#mensagem');
    const ios = document.querySelector('#ios');
    const history = document.querySelector('#historico');
    const occupiedLockers = document.querySelector('#lockers-ocupados');
    let csrf = '';
    let vapid = '';

    const show = (text, ok) => {
        message.textContent = text;
        message.className = 'alert mt-3 ' + (ok ? 'alert-success' : 'alert-danger');
    };

    const add = (parent, tag, text, className) => {
        const element = document.createElement(tag);
        element.textContent = text;
        if (className) element.className = className;
        parent.appendChild(element);
        return element;
    };

    const dateBR = value => {
        const parts = String(value).match(/^(\d{4})-(\d{2})-(\d{2})[ T](\d{2}):(\d{2})/);
        return parts ? parts[3] + '/' + parts[2] + '/' + parts[1] + ' às ' + parts[4] + ':' + parts[5] : value;
    };

    if (ios && /iphone|ipad|ipod/i.test(navigator.userAgent) && !window.matchMedia('(display-mode: standalone)').matches) {
        ios.classList.remove('d-none');
    }

    try {
        const response = await fetch('../api/morador.php', {cache: 'no-store'});
        const data = await response.json();
        if (!data.ok) throw new Error(data.erro);
        csrf = data.csrf;
        vapid = data.vapid_public_key;
        houses.textContent = data.casas.length ? data.casas.map(house => house.nome).join(', ') : 'Nenhuma residência vinculada.';
    } catch (error) {
        show(error.message || 'Não foi possível carregar sua residência.', false);
        if (button) button.disabled = true;
    }

    try {
        const response = await fetch('../api/historico-morador.php?atualizar=' + Date.now(), {cache: 'no-store'});
        const data = await response.json();
        if (!data.ok) throw new Error(data.erro);
        history.textContent = '';

        if (!data.historico.length) {
            add(history, 'div', 'Nenhum registro encontrado.', 'text-secondary');
        }

        data.historico.forEach(item => {
            const pendingCall = item.tipo === 'CHAMADA' && (item.status === 'AGUARDANDO' || item.status === 'VISUALIZADA');
            const pendingLocker = item.status === 'OCUPADO';
            const pending = pendingCall || pendingLocker;
            const card = add(history, pendingCall ? 'a' : 'div', '', 'border rounded p-3 bg-light text-decoration-none text-dark');
            if (pendingCall) card.href = 'chamada.php?token=' + encodeURIComponent(item.token_publico);

            const status = add(card, 'div', '', 'd-flex align-items-center gap-2 mb-2 fw-bold ' + (pending ? 'text-danger' : 'text-success'));
            add(status, 'span', pendingLocker ? '📦' : (pendingCall ? '⚠️' : '✅'), 'fs-3');
            add(status, 'span', pendingLocker ? 'AGUARDANDO RETIRADA' : (pendingCall ? 'NÃO RESPONDIDA' : (item.status === 'RETIRADO' ? 'RETIRADO' : 'RESPONDIDA')), 'flex-grow-1');
            add(card, 'div', item.casa, 'fw-bold');
            add(card, 'div', dateBR(item.data_hora), 'small text-secondary mb-2');
            add(card, 'div', item.mensagem);
            if (item.resposta) add(card, 'div', 'Resposta: ' + item.resposta, 'text-primary mt-2');
            if (item.locker) add(card, 'div', 'Locker: ' + item.locker, 'text-success fw-bold mt-1');
        });
    } catch (error) {
        history.textContent = '';
        add(history, 'div', error.message || 'Não foi possível carregar o histórico.', 'text-danger');
    }

    try {
        const response = await fetch('../api/lockers-morador.php?atualizar=' + Date.now(), {cache: 'no-store'});
        const data = await response.json();
        if (!data.ok) throw new Error(data.erro);
        csrf = data.csrf;
        occupiedLockers.textContent = '';

        if (!data.lockers.length) {
            add(occupiedLockers, 'div', 'Nenhuma entrega aguardando retirada.', 'resident-occupied-empty');
        }

        data.lockers.forEach(item => {
            const card = add(occupiedLockers, 'div', '', 'resident-occupied-card');
            const icon = add(card, 'div', '', 'resident-occupied-icon');
            const iconDrawing = document.createElement('i');
            iconDrawing.className = 'bi bi-box-seam-fill';
            icon.appendChild(iconDrawing);

            const copy = add(card, 'div', '', 'resident-occupied-copy');
            add(copy, 'strong', item.locker);
            add(copy, 'span', item.casa + ' · entregue em ' + dateBR(item.data_ocupacao));

            const releaseButton = add(card, 'button', '', 'resident-release-button');
            releaseButton.type = 'button';
            const releaseIcon = document.createElement('i');
            releaseIcon.className = 'bi bi-unlock-fill';
            const releaseText = document.createElement('span');
            releaseText.textContent = 'LIBERAR LOCKER';
            releaseButton.appendChild(releaseIcon);
            releaseButton.appendChild(releaseText);
            let confirming = false;
            let confirmationTimeout = null;

            releaseButton.onclick = async () => {
                if (!confirming) {
                    confirming = true;
                    releaseButton.classList.add('is-confirming');
                    releaseText.textContent = 'CONFIRMAR RETIRADA';
                    confirmationTimeout = setTimeout(() => {
                        confirming = false;
                        releaseButton.classList.remove('is-confirming');
                        releaseText.textContent = 'LIBERAR LOCKER';
                    }, 8000);
                    return;
                }

                clearTimeout(confirmationTimeout);
                releaseButton.disabled = true;
                try {
                    const releaseResponse = await fetch('../api/liberar-locker.php', {
                        method: 'POST',
                        cache: 'no-store',
                        headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf},
                        body: JSON.stringify({id_locker: item.id_locker})
                    });
                    const releaseData = await releaseResponse.json();
                    if (!releaseData.ok) throw new Error(releaseData.erro);
                    card.classList.add('is-released');
                    show(releaseData.mensagem, true);
                    setTimeout(() => window.portariaNavegar('painel.php'), 850);
                } catch (error) {
                    show(error.message || 'Não foi possível liberar o locker.', false);
                    confirming = false;
                    releaseButton.disabled = false;
                    releaseButton.classList.remove('is-confirming');
                    releaseText.textContent = 'LIBERAR LOCKER';
                }
            };
        });
    } catch (error) {
        occupiedLockers.textContent = '';
        add(occupiedLockers, 'div', error.message || 'Não foi possível carregar os lockers.', 'text-danger');
    }

    const decodeVapid = value => {
        const padding = '='.repeat((4 - value.length % 4) % 4);
        const binary = atob((value + padding).replace(/-/g, '+').replace(/_/g, '/'));
        return Uint8Array.from([...binary].map(character => character.charCodeAt(0)));
    };

    if (button) button.onclick = async () => {
        try {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                throw new Error('Este navegador não oferece suporte a notificações Push.');
            }
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') throw new Error('Permissão de notificações não concedida.');
            const registration = await navigator.serviceWorker.register('../service-worker.js?v=5', {scope: '../'});
            await registration.update();
            const existing = await registration.pushManager.getSubscription();
            const subscription = existing || await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: decodeVapid(vapid)
            });
            const subscriptionData = subscription.toJSON();
            subscriptionData.contentEncoding = (PushManager.supportedContentEncodings || ['aes128gcm'])[0];
            const response = await fetch('../api/salvar-subscription.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json', 'X-CSRF-Token': csrf},
                body: JSON.stringify(subscriptionData)
            });
            const data = await response.json();
            if (!data.ok) throw new Error(data.erro);
            show('Notificações ativadas neste dispositivo.', true);
        } catch (error) {
            show(error.message || 'Não foi possível ativar as notificações.', false);
        }
    };
})();
