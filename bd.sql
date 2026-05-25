CREATE DATABASE IF NOT EXISTS agenda;
USE agenda;

CREATE TABLE IF NOT EXISTS contatos (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL,
telefone VARCHAR(20) NOT NULL
);

INSERT INTO contatos (nome, email, telefone) VALUES
('Ana Silva', 'ana.silva@email.com', '(11) 91234-5678'),
('Bruno Costa', 'bruno.costa@email.com', '(21) 98765-4321'),
('Carla Mendes', 'carla.mendes@email.com', '(31) 99876-5432'),
('Diego Rocha', 'diego.rocha@email.com', '(41) 97654-3210'),
('Elena Ferreira', 'elena.ferreira@email.com', '(51) 96543-2109');

USE agenda;

ALTER TABLE contatos 
ADD COLUMN created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP;

CREATE TABLE IF NOT EXISTS clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    cpf VARCHAR(14) UNIQUE NOT NULL,
    email VARCHAR(100),
    telefone VARCHAR(14),
    endereco VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


CREATE TABLE IF NOT EXISTS produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10,2) NOT NULL,
    estoque INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES 
('Diego Rocha', '111.222.333-44', 'diego.rocha@email.com', '(41) 97654-3210', 'Rua das Flores, 123'),
('Elena Ferreira', '555.666.777-88', 'elena.ferreira@email.com', '(51) 96543-2109', 'Avenida Central, 456'),
('Fábio Gomes', '999.888.777-66', 'fabio.gomes@email.com', '(61) 95432-1098', 'Praça da Matriz, 78');

INSERT INTO produtos (nome, descricao, preco, estoque) VALUES 
('Notebook Senai', 'Notebook para estudos e programação', 3500.00, 15),
('Mouse Sem Fio', 'Mouse ergonômico bluetooth', 120.50, 40),
('Teclado Mecânico', 'Teclado mecânico switch azul', 250.00, 25);


truncate TABLE contatos;

INSERT INTO contatos (nome, email, telefone) VALUES
('Ana Silva', 'ana.silva@email.com', '(11) 91234-5678'),
('Bruno Costa', 'bruno.costa@email.com', '(21) 98765-4321'),
('Carla Mendes', 'carla.mendes@email.com', '(31) 99876-5432'),
('Diego Rocha', 'diego.rocha@email.com', '(41) 97654-3210'),
('Elena Ferreira', 'elena.ferreira@email.com', '(51) 96543-2109');

INSERT INTO contatos (nome, email, telefone) 
VALUES ('Zeca Pagodinho', 'zeca@email.com', '(21) 99999-8888');

ALTER TABLE produtos ADD COLUMN imagem VARCHAR(255) NULL;




