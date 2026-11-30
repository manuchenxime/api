-- Execute este arquivo SOMENTE se a tabela doadores já existir na versão antiga
-- do projeto, sem as colunas cep e atualizado_em.
USE sistema_doadores;

ALTER TABLE doadores
    ADD COLUMN cep VARCHAR(8) NULL AFTER cidade,
    ADD COLUMN atualizado_em TIMESTAMP NOT NULL
        DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP AFTER criado_em;
