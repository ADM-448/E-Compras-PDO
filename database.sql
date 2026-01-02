-- Apaga o banco se já existir para começar do zero (útil para testes)
DROP DATABASE IF EXISTS e_compras_pdo;

CREATE DATABASE e_compras_pdo;
USE e_compras_pdo;

-- 1. Tabela de Produtos (Seu código original)
CREATE TABLE produtos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    descricao VARCHAR(255) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    imagem VARCHAR(255)
);

-- 2. Tabela de Clientes (Necessária para o Carrinho)
CREATE TABLE clientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    cpf VARCHAR(20) NOT NULL
);

-- 3. Tabela de Vendas (Cabeçalho do Pedido)
CREATE TABLE vendas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    cliente_id INT NOT NULL,
    data_venda DATETIME DEFAULT CURRENT_TIMESTAMP,
    valor_total DECIMAL(10,2) NOT NULL,
    forma_pagamento VARCHAR(50),
    FOREIGN KEY (cliente_id) REFERENCES clientes(id)
);

-- 4. Tabela de Itens da Venda (Detalhes do Pedido)
CREATE TABLE itens_venda (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venda_id INT NOT NULL,
    produto_id INT NOT NULL,
    quantidade INT NOT NULL,
    preco_unitario DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (venda_id) REFERENCES vendas(id),
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);

-- --- DADOS INICIAIS (SEED) ---

-- Inserindo Produtos
INSERT INTO produtos (descricao, preco, imagem) VALUES 
('Notebook', 1890.00, 'notebook.png'),
('Teclado', 120.00, 'teclado.jpg'),
('Tablet', 590.89, 'tablet.jpg'),
('Oculos VR', 2300.00, 'oculos.png'),
('Iphone', 1890.00, 'iphone.jpg'),
('Fone de Ouvido', 490.00, 'fone.png');

-- Inserindo Clientes (Para o select não vir vazio)
INSERT INTO clientes (nome, cpf) VALUES 
('Ademar Full Stack', '123.456.789-00'),
('Fulano de Tal', '111.222.333-44'),
('Maria Developer', '555.666.777-88');