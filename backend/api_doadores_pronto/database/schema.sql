CREATE DATABASE IF NOT EXISTS sistema_doadores
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE sistema_doadores;

CREATE TABLE IF NOT EXISTS doadores (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nome VARCHAR(150) NOT NULL,
    data_nascimento DATE NOT NULL,
    tipo_sanguineo VARCHAR(3) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    email VARCHAR(150) NULL,
    cidade VARCHAR(100) NOT NULL,
    cep VARCHAR(8) NULL,
    status ENUM('ATIVO', 'INATIVO') NOT NULL DEFAULT 'ATIVO',
    criado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    atualizado_em TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_doadores_email (email),
    KEY idx_doadores_nome (nome),
    KEY idx_doadores_cidade (cidade),
    KEY idx_doadores_tipo_sanguineo (tipo_sanguineo),
    KEY idx_doadores_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
