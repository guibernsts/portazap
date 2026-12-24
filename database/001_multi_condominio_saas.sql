USE apps;

-- Complementa a estrutura multi-condominio que ja esta em uso.
-- Nao cria nem remove condominios e preserva todos os dados existentes.

SET @coluna_codigo_plano = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='codigo_plano');
SET @sql = IF(@coluna_codigo_plano=0, "ALTER TABLE portaria_condominio ADD COLUMN codigo_plano VARCHAR(40) NULL AFTER chave", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_id_produto_saas = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='id_produto_saas');
SET @sql = IF(@coluna_id_produto_saas=0, "ALTER TABLE portaria_condominio ADD COLUMN id_produto_saas INT UNSIGNED NULL AFTER codigo_plano", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_limite_casas = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='limite_casas');
SET @sql = IF(@coluna_limite_casas=0, "ALTER TABLE portaria_condominio ADD COLUMN limite_casas INT UNSIGNED NOT NULL DEFAULT 10 AFTER id_produto_saas", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @sql = IF(
    @coluna_limite_casas=0,
    "UPDATE portaria_condominio c LEFT JOIN (SELECT id_condominio,COUNT(*) AS total FROM portaria_casas GROUP BY id_condominio) casas ON casas.id_condominio=c.id SET c.limite_casas=CASE WHEN COALESCE(casas.total,0)<=10 THEN 10 WHEN COALESCE(casas.total,0)<=25 THEN 25 ELSE 50 END",
    "SELECT 1"
);
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_status_assinatura = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='status_assinatura');
SET @sql = IF(@coluna_status_assinatura=0, "ALTER TABLE portaria_condominio ADD COLUMN status_assinatura VARCHAR(20) NOT NULL DEFAULT 'ATIVO' AFTER limite_casas", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_pagarme_order_id = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='pagarme_order_id');
SET @sql = IF(@coluna_pagarme_order_id=0, "ALTER TABLE portaria_condominio ADD COLUMN pagarme_order_id VARCHAR(100) NULL AFTER status_assinatura", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_validade_inicio = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='validade_inicio');
SET @sql = IF(@coluna_validade_inicio=0, "ALTER TABLE portaria_condominio ADD COLUMN validade_inicio DATETIME NULL AFTER pagarme_order_id", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @coluna_validade_fim = (SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND COLUMN_NAME='validade_fim');
SET @sql = IF(@coluna_validade_fim=0, "ALTER TABLE portaria_condominio ADD COLUMN validade_fim DATETIME NULL AFTER validade_inicio", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @indice_pedido = (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND INDEX_NAME='uq_portaria_condominio_pedido');
SET @sql = IF(@indice_pedido=0, "ALTER TABLE portaria_condominio ADD UNIQUE KEY uq_portaria_condominio_pedido (pagarme_order_id)", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @indice_plano = (SELECT COUNT(*) FROM information_schema.STATISTICS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='portaria_condominio' AND INDEX_NAME='idx_portaria_condominio_plano');
SET @sql = IF(@indice_plano=0, "ALTER TABLE portaria_condominio ADD KEY idx_portaria_condominio_plano (status_assinatura,codigo_plano)", "SELECT 1");
PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

UPDATE portaria_condominio
SET codigo_plano=CASE
        WHEN limite_casas<=10 THEN 'ATE_10_CASAS'
        WHEN limite_casas<=25 THEN 'ATE_25_CASAS'
        ELSE 'ATE_50_CASAS'
    END
WHERE codigo_plano IS NULL OR codigo_plano='';
