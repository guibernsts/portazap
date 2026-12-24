<?php
declare(strict_types=1);

require_once dirname(__DIR__, 3) . '/iadm/class/encurtador_url.php';
require_once dirname(__DIR__, 3) . '/crm/whatsapp/funcoes.php';

function call_short_url(PortariaDatabase $pdo, string $url, string $expires): string
{
    $stmt = $pdo->prepare('SELECT chave FROM maintables.urls_encurtadas WHERE url = ? AND ativo = 1 AND (expira_em IS NULL OR expira_em >= NOW()) ORDER BY id_url DESC LIMIT 1');
    $stmt->execute(array($url));
    $key = (string) $stmt->fetchColumn();

    if ($key === '') {
        $key = geraUrlCurta($url, $expires);
    }
    if ($key === '') {
        return $url;
    }
    return 'https://iadmpro.com/b/' . $key;
}

function send_call_whatsapp(PortariaDatabase $pdo, int $houseId, string $houseName, string $message, string $token, string $expires): array
{
    global $config;
    $stmt = $pdo->prepare("SELECT u.id, u.numeros FROM apps.portaria_usuarios u INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_usuario = u.id WHERE uc.id_casa = ? AND u.ativo = 1 AND u.numeros IS NOT NULL AND TRIM(u.numeros) <> ''");
    $stmt->execute(array($houseId));
    $rows = $stmt->fetchAll();
    $phones = array();

    foreach ($rows as $row) {
        foreach (explode(',', (string) $row['numeros']) as $phone) {
            $phone = preg_replace('/\D+/', '', $phone);
            if ($phone !== '') {
                $phones[$phone] = (int) $row['id'];
            }
        }
    }
    if (!$phones) {
        return array('enviadas' => 0, 'falhas' => 0);
    }

    $instance = '35C8C7A369108068350DF04BC375D667';
    $available = $pdo->prepare('SELECT 1 AS disponivel FROM crm.z_api WHERE connected = 1 AND id_instancia = ? LIMIT 1');
    $available->execute(array($instance));
    if (!$available->fetchColumn()) {
        return array('enviadas' => 0, 'falhas' => count($phones));
    }

    $sent = 0;
    $failed = 0;

    foreach ($phones as $phone => $userId) {
        $signature = hash_hmac('sha256', 'portaria-whatsapp|' . $token . '|' . $userId, $config['app']['ip_hash_secret']);
        $accessUrl = rtrim($config['app']['base_url'], '/') . '/morador/acesso-whatsapp.php?token=' . $token . '&usuario=' . $userId . '&assinatura=' . $signature;
        $linkExpires = date('Y-m-d H:i:s', time() + (int) ($config['app']['whatsapp_link_ttl_seconds'] ?? 300));
        $shortUrl = call_short_url($pdo, $accessUrl, $linkExpires);
        $text = "Entregador na porta.\n" . $houseName . ': ' . $message . "\n\nToque no link para informar que recebeu:\n" . $shortUrl;
        try {
            $result = whatsDireto($instance, $phone, $text);
            if ($result === false || $result === '') {
                $failed++;
            } else {
                $sent++;
            }
        } catch (Throwable $e) {
            $failed++;
            error_log('Portaria WhatsApp: ' . $e->getMessage());
        }
    }
    return array('enviadas' => $sent, 'falhas' => $failed);
}

function send_locker_whatsapp(PortariaDatabase $pdo, int $houseId, string $houseName, string $lockerName): array
{
    $stmt = $pdo->prepare("SELECT u.numeros FROM apps.portaria_usuarios u INNER JOIN apps.portaria_usuarios_casas uc ON uc.id_usuario = u.id WHERE uc.id_casa = ? AND u.ativo = 1 AND u.numeros IS NOT NULL AND TRIM(u.numeros) <> ''");
    $stmt->execute(array($houseId));
    $rows = $stmt->fetchAll();
    $phones = array();

    foreach ($rows as $row) {
        foreach (explode(',', (string) $row['numeros']) as $phone) {
            $phone = preg_replace('/\D+/', '', $phone);
            if ($phone !== '') {
                $phones[$phone] = true;
            }
        }
    }
    if (!$phones) {
        return array('enviadas' => 0, 'falhas' => 0);
    }

    $instance = '35C8C7A369108068350DF04BC375D667';
    $available = $pdo->prepare('SELECT 1 AS disponivel FROM crm.z_api WHERE connected = 1 AND id_instancia = ? LIMIT 1');
    $available->execute(array($instance));
    if (!$available->fetchColumn()) {
        return array('enviadas' => 0, 'falhas' => count($phones));
    }

    $sent = 0;
    $failed = 0;
    $text = "Encomenda no locker.\n" . $houseName . ': sua encomenda foi deixada no ' . $lockerName . '.';

    foreach ($phones as $phone => $unused) {
        try {
            $result = whatsDireto($instance, $phone, $text);
            if ($result === false || $result === '') {
                $failed++;
            } else {
                $sent++;
            }
        } catch (Throwable $e) {
            $failed++;
            error_log('Portaria locker WhatsApp: ' . $e->getMessage());
        }
    }
    return array('enviadas' => $sent, 'falhas' => $failed);
}
