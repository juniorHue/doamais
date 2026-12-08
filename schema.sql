-- Banco de dados do projeto Doa+
-- Importe este arquivo no phpMyAdmin (aba "Importar") ou rode: mysql -u root < schema.sql

CREATE DATABASE IF NOT EXISTS doamais CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE doamais;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL,
    tipo ENUM('doador','ong') NOT NULL DEFAULT 'doador',
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS mensagens (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL,
    assunto VARCHAR(150) NOT NULL,
    mensagem TEXT NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
