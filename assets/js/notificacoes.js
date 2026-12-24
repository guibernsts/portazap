(() => {
    const button = document.querySelector('#ativar');
    const message = document.querySelector('#mensagem');
    const ios = document.querySelector('#ios');
    let csrf = '';
    let vapid = '';

    function show(text, ok) {
        message.textContent = text;
        message.className = 'alert mt-3 ' + (ok ? 'alert-success' : 'alert-danger');
    }

    function decodeVapid(value) {
        const padding = '='.repeat((4 - value.length % 4) % 4);
        const binary = atob((value + padding).replace(/-/g, '+').replace(/_/g, '/'));
        return Uint8Array.from([...binary].map((character) => character.charCodeAt(0)));
    }

    if (/iphone|ipad|ipod/i.test(navigator.userAgent) && !window.matchMedia('(display-mode: standalone)').matches) {
        ios.classList.remove('d-none');
    }

    fetch('../api/morador.php', {cache: 'no-store'})
        .then((response) => response.json())
        .then((data) => {
            if (!data.ok) {
                throw new Error(data.erro);
            }
            csrf = data.csrf;
            vapid = data.vapid_public_key;
        })
        .catch((error) => {
            show(error.message || 'Não foi possível preparar as notificações.', false);
            button.disabled = true;
        });

    button.onclick = async () => {
        button.disabled = true;
        try {
            if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
                throw new Error('Este navegador não oferece suporte a notificações Push.');
            }
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                throw new Error('Permissão de notificações não concedida.');
            }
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
            if (!data.ok) {
                throw new Error(data.erro);
            }
            show('Notificações ativadas neste aparelho.', true);
            setTimeout(() => window.portariaNavegar('painel.php'), 850);
        } catch (error) {
            show(error.message || 'Não foi possível ativar as notificações.', false);
            button.disabled = false;
        }
    };
})();
