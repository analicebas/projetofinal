CREATE DATABASE gp8_grandprix;

USE gp8_grandprix;

CREATE TABLE unidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cidade VARCHAR(100) NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    senha VARCHAR(255) NOT NULL,
    perfil VARCHAR(20) NOT NULL,
    unidade_id INT,
    ativo INT DEFAULT 1,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO unidades (nome, cidade) VALUES
('SENAI Unidade 1', 'Cidade 1'),
('SENAI Unidade 2', 'Cidade 2');