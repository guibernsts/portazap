-- PortaZap - estrutura consolidada do banco `apps`
-- Compatível com MySQL 5.7+ e MySQL 8.x.

USE `apps`;

CREATE TABLE `portaria_condominio` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nome` VARCHAR(150) NOT NULL,
  `chave` VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `codigo_plano` VARCHAR(40) NULL,
  `id_produto_saas` INT UNSIGNED NULL,
  `limite_casas` INT UNSIGNED NOT NULL DEFAULT 10,
  `status_assinatura` VARCHAR(20) NOT NULL DEFAULT 'ATIVO',
  `pagarme_order_id` VARCHAR(100) NULL,
  `validade_inicio` DATETIME NULL,
  `validade_fim` DATETIME NULL,
  `latitude` DECIMAL(10,7) NULL,
  `longitude` DECIMAL(10,7) NULL,
  `qtd_tentativa_entregador` INT UNSIGNED NOT NULL DEFAULT 10,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_atualizacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_condominio_chave` (`chave`),
  UNIQUE KEY `uq_portaria_condominio_pedido` (`pagarme_order_id`),
  KEY `idx_portaria_condominio_plano` (`status_assinatura`, `codigo_plano`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_casas` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_condominio` INT UNSIGNED NOT NULL,
  `nome` VARCHAR(100) NOT NULL,
  `descricao` VARCHAR(255) NULL,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_portaria_casas_condominio_nome` (`id_condominio`, `ativo`, `nome`),
  CONSTRAINT `fk_portaria_casas_condominio`
    FOREIGN KEY (`id_condominio`) REFERENCES `portaria_condominio` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_usuarios` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_condominio` INT UNSIGNED NOT NULL,
  `nome` VARCHAR(120) NOT NULL,
  `email` VARCHAR(190) NOT NULL,
  `senha_hash` VARCHAR(255) NOT NULL,
  `numeros` TEXT NULL,
  `admin` TINYINT(1) NOT NULL DEFAULT 0,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultimo_login` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_usuarios_email` (`email`),
  KEY `idx_portaria_usuarios_condominio` (`id_condominio`, `ativo`, `nome`),
  CONSTRAINT `fk_portaria_usuarios_condominio`
    FOREIGN KEY (`id_condominio`) REFERENCES `portaria_condominio` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_usuarios_casas` (
  `id_usuario` INT UNSIGNED NOT NULL,
  `id_casa` INT UNSIGNED NOT NULL,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_usuario`, `id_casa`),
  KEY `idx_portaria_usuarios_casas_casa` (`id_casa`, `id_usuario`),
  CONSTRAINT `fk_portaria_usuarios_casas_usuario`
    FOREIGN KEY (`id_usuario`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_portaria_usuarios_casas_casa`
    FOREIGN KEY (`id_casa`) REFERENCES `portaria_casas` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_codigos_entrega` (
  `id_casa` INT UNSIGNED NOT NULL,
  `codigo` VARCHAR(30) NOT NULL,
  `id_usuario_atualizacao` INT UNSIGNED NOT NULL,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_atualizacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_casa`),
  KEY `idx_portaria_codigos_entrega_usuario` (`id_usuario_atualizacao`),
  CONSTRAINT `fk_portaria_codigos_entrega_casa`
    FOREIGN KEY (`id_casa`) REFERENCES `portaria_casas` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE,
  CONSTRAINT `fk_portaria_codigos_entrega_usuario`
    FOREIGN KEY (`id_usuario_atualizacao`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_login_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `seletor` CHAR(32) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `token_hash` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `expira_em` DATETIME NOT NULL,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultimo_uso` DATETIME NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_login_tokens_seletor` (`seletor`),
  KEY `idx_portaria_login_tokens_usuario` (`id_usuario`),
  KEY `idx_portaria_login_tokens_expira` (`expira_em`),
  CONSTRAINT `fk_portaria_login_tokens_usuario`
    FOREIGN KEY (`id_usuario`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_push_subscriptions` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_usuario` INT UNSIGNED NOT NULL,
  `endpoint` TEXT NOT NULL,
  `endpoint_hash` BINARY(32) NOT NULL,
  `p256dh` VARCHAR(255) NOT NULL,
  `auth` VARCHAR(255) NOT NULL,
  `content_encoding` VARCHAR(20) NOT NULL DEFAULT 'aes128gcm',
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_atualizacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_push_endpoint_hash` (`endpoint_hash`),
  KEY `idx_portaria_push_usuario_ativo` (`id_usuario`, `ativo`),
  CONSTRAINT `fk_portaria_push_usuario`
    FOREIGN KEY (`id_usuario`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_tipos_resposta` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` VARCHAR(100) NOT NULL,
  `mensagem` VARCHAR(500) NOT NULL,
  `solicita_locker` TINYINT(1) NOT NULL DEFAULT 0,
  `ordem` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_portaria_tipos_resposta_ativo_ordem` (`ativo`, `ordem`, `id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `portaria_tipos_resposta` (`titulo`, `mensagem`, `solicita_locker`, `ordem`, `ativo`) VALUES
('Estou indo buscar', 'Recebi, estou indo buscar.', 0, 10, 1),
('Deixar no locker', 'Nao posso receber. Entre em contato pela portaria eletronica para deixar no locker.', 1, 20, 1);

CREATE TABLE `portaria_lockers` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_condominio` INT UNSIGNED NOT NULL,
  `nome` VARCHAR(100) NOT NULL,
  `ordem` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `ativo` TINYINT(1) NOT NULL DEFAULT 1,
  `data_cadastro` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_lockers_condominio_nome` (`id_condominio`, `nome`),
  KEY `idx_portaria_lockers_condominio_ordem` (`id_condominio`, `ativo`, `ordem`, `id`),
  CONSTRAINT `fk_portaria_lockers_condominio`
    FOREIGN KEY (`id_condominio`) REFERENCES `portaria_condominio` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_chamadas` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_casa` INT UNSIGNED NOT NULL,
  `token_publico` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `mensagem` VARCHAR(500) NOT NULL,
  `data_hora` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` ENUM('AGUARDANDO', 'VISUALIZADA', 'CONFIRMADA', 'EXPIRADA') NOT NULL DEFAULT 'AGUARDANDO',
  `data_visualizacao` DATETIME NULL,
  `id_tipo_resposta` INT UNSIGNED NULL,
  `id_locker` INT UNSIGNED NULL,
  `data_confirmacao` DATETIME NULL,
  `data_deposito_locker` DATETIME NULL,
  `data_retirada_locker` DATETIME NULL,
  `id_usuario_retirada_locker` INT UNSIGNED NULL,
  `expira_em` DATETIME NOT NULL,
  `tentativas_push` TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `ultimo_push` DATETIME NULL,
  `ip_hash` BINARY(32) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_chamadas_token` (`token_publico`),
  KEY `idx_portaria_chamadas_casa_data` (`id_casa`, `data_hora`),
  KEY `idx_portaria_chamadas_ip_data` (`ip_hash`, `data_hora`),
  KEY `idx_portaria_chamadas_status_expira` (`status`, `expira_em`),
  KEY `idx_portaria_chamadas_usuario_retirada` (`id_usuario_retirada_locker`),
  CONSTRAINT `fk_portaria_chamadas_casa`
    FOREIGN KEY (`id_casa`) REFERENCES `portaria_casas` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_chamadas_tipo_resposta`
    FOREIGN KEY (`id_tipo_resposta`) REFERENCES `portaria_tipos_resposta` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_chamadas_locker`
    FOREIGN KEY (`id_locker`) REFERENCES `portaria_lockers` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_chamadas_usuario_retirada`
    FOREIGN KEY (`id_usuario_retirada_locker`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_entregas_locker` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_casa` INT UNSIGNED NOT NULL,
  `id_locker` INT UNSIGNED NOT NULL,
  `token_ocupacao` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL,
  `data_hora` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `data_retirada` DATETIME NULL,
  `id_usuario_retirada` INT UNSIGNED NULL,
  `ip_hash` BINARY(32) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_portaria_entregas_locker_ocupacao` (`token_ocupacao`),
  KEY `idx_portaria_entregas_locker_casa_data` (`id_casa`, `data_hora`),
  KEY `idx_portaria_entregas_locker_ip_data` (`ip_hash`, `data_hora`),
  KEY `idx_portaria_entregas_locker_usuario_retirada` (`id_usuario_retirada`),
  CONSTRAINT `fk_portaria_entregas_locker_casa`
    FOREIGN KEY (`id_casa`) REFERENCES `portaria_casas` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_entregas_locker_locker`
    FOREIGN KEY (`id_locker`) REFERENCES `portaria_lockers` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_entregas_locker_usuario_retirada`
    FOREIGN KEY (`id_usuario_retirada`) REFERENCES `portaria_usuarios` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `portaria_lockers_ocupacoes` (
  `id_locker` INT UNSIGNED NOT NULL,
  `id_casa` INT UNSIGNED NOT NULL,
  `token_ocupacao` CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  `tipo_origem` ENUM('DIRETO', 'CHAMADA') NOT NULL,
  `data_ocupacao` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_locker`),
  UNIQUE KEY `uq_portaria_lockers_ocupacoes_token` (`token_ocupacao`),
  KEY `idx_portaria_lockers_ocupacoes_casa` (`id_casa`, `data_ocupacao`),
  CONSTRAINT `fk_portaria_lockers_ocupacoes_locker`
    FOREIGN KEY (`id_locker`) REFERENCES `portaria_lockers` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT `fk_portaria_lockers_ocupacoes_casa`
    FOREIGN KEY (`id_casa`) REFERENCES `portaria_casas` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
