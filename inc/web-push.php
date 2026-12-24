<?php
declare(strict_types=1);

function send_call_push(PortariaDatabase $pdo, int $houseId, string $houseName, string $message, string $token): array
{
    global $config;
    return send_house_push(
        $pdo,
        $houseId,
        'Alguém está na portaria',
        $houseName . ': ' . $message,
        rtrim($config['app']['base_url'], '/') . '/morador/chamada.php?token=' . $token,
        'portaria-' . $token,
        120
    );
}

function send_locker_push(PortariaDatabase $pdo, int $houseId, string $houseName, string $lockerName): array
{
    global $config;
    return send_house_push(
        $pdo,
        $houseId,
        'Encomenda no locker',
        $houseName . ': sua encomenda foi deixada no ' . $lockerName . '.',
        rtrim($config['app']['base_url'], '/') . '/morador/painel.php',
        'portaria-locker-' . $houseId . '-' . time(),
        86400
    );
}

function send_house_push(PortariaDatabase $pdo, int $houseId, string $title, string $body, string $url, string $tag, int $ttl): array
{
    global $config;
    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        return array('enviadas' => 0, 'falhas' => 0, 'indisponivel' => true);
    }
    require_once $autoload;

    $stmt = $pdo->prepare('SELECT ps.id, ps.endpoint, ps.p256dh, ps.auth, ps.content_encoding FROM apps.portaria_push_subscriptions ps INNER JOIN apps.portaria_usuarios u ON u.id = ps.id_usuario AND u.ativo = 1 INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_usuario = u.id WHERE uc.id_casa = ? AND ps.ativo = 1');
    $stmt->execute(array($houseId));
    $rows = $stmt->fetchAll();

    $webPush = new Minishlink\WebPush\WebPush(array('VAPID' => array(
        'subject' => $config['vapid']['subject'],
        'publicKey' => $config['vapid']['public_key'],
        'privateKey' => $config['vapid']['private_key'],
    )));
    $payload = json_encode(array(
        'title' => $title,
        'body' => $body,
        'url' => $url,
        'tag' => $tag,
    ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $ids = array();
    foreach ($rows as $row) {
        $subscription = Minishlink\WebPush\Subscription::create(array(
            'endpoint' => $row['endpoint'],
            'publicKey' => $row['p256dh'],
            'authToken' => $row['auth'],
            'contentEncoding' => $row['content_encoding'],
        ));
        $webPush->queueNotification($subscription, $payload, array(
            'TTL' => $ttl,
            'urgency' => 'high',
        ));
        $ids[$row['endpoint']] = (int) $row['id'];
    }

    $sent = 0;
    $failed = 0;
    foreach ($webPush->flush() as $report) {
        $endpoint = (string) $report->getRequest()->getUri();
        if ($report->isSuccess()) {
            $sent++;
            continue;
        }
        $failed++;
        if ($report->isSubscriptionExpired() && isset($ids[$endpoint])) {
            $disable = $pdo->prepare('UPDATE apps.portaria_push_subscriptions SET ativo = 0 WHERE id = ?');
            $disable->execute(array($ids[$endpoint]));
        }
    }

    return array('enviadas' => $sent, 'falhas' => $failed, 'indisponivel' => false);
}
