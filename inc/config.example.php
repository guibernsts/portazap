<?php
return array(
    'app' => array(
        'base_url' => 'https://seu-dominio.com/apps/portaria',
        'timezone' => 'America/Sao_Paulo',
        'ip_hash_secret' => 'TROQUE_POR_UM_SEGREDO_ALEATORIO_LONGO',
        'chamada_ttl_seconds' => 90,
        'whatsapp_link_ttl_seconds' => 300,
        'poll_interval_ms' => 3000,
        'push_interval_seconds' => 15,
        'push_max_attempts' => 6,
        'rate_limit_window_seconds' => 300,
        'rate_limit_max_per_ip' => 5,
        'rate_limit_max_per_house' => 10,
    ),
    'vapid' => array(
        'subject' => 'mailto:contato@seu-dominio.com',
        'public_key' => 'SUA_CHAVE_PUBLICA',
        'private_key' => 'SUA_CHAVE_PRIVADA',
    ),
);
