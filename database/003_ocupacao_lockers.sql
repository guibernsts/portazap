USE `apps`;

SET @schema_name = DATABASE();

SET @has_token = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND COLUMN_NAME='token_ocupacao');
SET @sql = IF(@has_token=0, "ALTER TABLE portaria_entregas_locker ADD COLUMN token_ocupacao CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NULL AFTER id_locker", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_retirada = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND COLUMN_NAME='data_retirada');
SET @sql = IF(@has_retirada=0, "ALTER TABLE portaria_entregas_locker ADD COLUMN data_retirada DATETIME NULL AFTER data_hora", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_usuario = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND COLUMN_NAME='id_usuario_retirada');
SET @sql = IF(@has_usuario=0, "ALTER TABLE portaria_entregas_locker ADD COLUMN id_usuario_retirada INT UNSIGNED NULL AFTER data_retirada", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_unique = (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND INDEX_NAME='uq_portaria_entregas_locker_ocupacao');
SET @sql = IF(@has_unique=0, "ALTER TABLE portaria_entregas_locker ADD UNIQUE KEY uq_portaria_entregas_locker_ocupacao (token_ocupacao)", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_user_index = (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND INDEX_NAME='idx_portaria_entregas_locker_usuario_retirada');
SET @sql = IF(@has_user_index=0, "ALTER TABLE portaria_entregas_locker ADD KEY idx_portaria_entregas_locker_usuario_retirada (id_usuario_retirada)", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_user_fk = (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=@schema_name AND TABLE_NAME='portaria_entregas_locker' AND CONSTRAINT_NAME='fk_portaria_entregas_locker_usuario_retirada' AND CONSTRAINT_TYPE='FOREIGN KEY');
SET @sql = IF(@has_user_fk=0, "ALTER TABLE portaria_entregas_locker ADD CONSTRAINT fk_portaria_entregas_locker_usuario_retirada FOREIGN KEY (id_usuario_retirada) REFERENCES portaria_usuarios (id) ON UPDATE CASCADE ON DELETE RESTRICT", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_call_retirada = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_chamadas' AND COLUMN_NAME='data_retirada_locker');
SET @sql = IF(@has_call_retirada=0, "ALTER TABLE portaria_chamadas ADD COLUMN data_retirada_locker DATETIME NULL AFTER data_deposito_locker", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_call_user = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_chamadas' AND COLUMN_NAME='id_usuario_retirada_locker');
SET @sql = IF(@has_call_user=0, "ALTER TABLE portaria_chamadas ADD COLUMN id_usuario_retirada_locker INT UNSIGNED NULL AFTER data_retirada_locker", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_call_user_index = (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=@schema_name AND TABLE_NAME='portaria_chamadas' AND INDEX_NAME='idx_portaria_chamadas_usuario_retirada');
SET @sql = IF(@has_call_user_index=0, "ALTER TABLE portaria_chamadas ADD KEY idx_portaria_chamadas_usuario_retirada (id_usuario_retirada_locker)", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

SET @has_call_user_fk = (SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE CONSTRAINT_SCHEMA=@schema_name AND TABLE_NAME='portaria_chamadas' AND CONSTRAINT_NAME='fk_portaria_chamadas_usuario_retirada' AND CONSTRAINT_TYPE='FOREIGN KEY');
SET @sql = IF(@has_call_user_fk=0, "ALTER TABLE portaria_chamadas ADD CONSTRAINT fk_portaria_chamadas_usuario_retirada FOREIGN KEY (id_usuario_retirada_locker) REFERENCES portaria_usuarios (id) ON UPDATE CASCADE ON DELETE RESTRICT", "SELECT 1");
PREPARE stmt FROM @sql; EXECUTE stmt; DEALLOCATE PREPARE stmt;

CREATE TABLE IF NOT EXISTS `portaria_lockers_ocupacoes` (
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
