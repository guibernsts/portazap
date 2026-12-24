USE `apps`;

CREATE TABLE IF NOT EXISTS `portaria_codigos_entrega` (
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
