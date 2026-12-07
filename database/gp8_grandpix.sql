--Sebastian--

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

CREATE TABLE eventos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT,
    ano INT NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    ativo INT DEFAULT 1,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE demandas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    unidade_id INT,
    titulo VARCHAR(150) NOT NULL,
    descricao TEXT NOT NULL,
    requisitos TEXT,
    status VARCHAR(20) DEFAULT 'aberta',
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id),
    FOREIGN KEY (unidade_id) REFERENCES unidades(id)
);

CREATE TABLE etapas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    evento_id INT NOT NULL,
    nome VARCHAR(100) NOT NULL,
    data_inicio DATE NOT NULL,
    data_fim DATE NOT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (evento_id) REFERENCES eventos(id)
);



INSERT INTO unidades (nome, cidade) VALUES
('SENAI Campus da Indústria', 'Curitiba'),('SENAI Boqueirão', 'Curitiba'),
('SENAI Portão', 'Curitiba'),('SENAI Celso Charuri', 'Curitiba'),
('SENAI Campo Largo', 'Campo Largo'),('SENAI Colombo', 'Colombo'),
('SENAI Paranaguá', 'Paranaguá'),('SENAI Rio Negro', 'Rio Negro'),
('SENAI São José dos Pinhais', 'São José dos Pinhais'),('SENAI Pinhais', 'Pinhais'),
('SENAI Rio Branco do Sul', 'Rio Branco do Sul');