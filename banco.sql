CREATE DATABASE IF NOT EXISTS livraria CHARACTER SET utf8mb4;
USE livraria;

CREATE TABLE livros (
  id INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  autor VARCHAR(100) NOT NULL,
  genero VARCHAR(50),
  preco DECIMAL(10,2) NOT NULL,
  quantidade INT NOT NULL DEFAULT 0,
  criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO livros (titulo, autor, genero, preco, quantidade) VALUES
('Dom Casmurro', 'Machado de Assis', 'Romance', 29.90, 10),
('O Cortiço', 'Aluísio Azevedo', 'Romance', 24.50, 5),
('Capitães da Areia', 'Jorge Amado', 'Romance', 32.00, 7),
('Vidas Secas', 'Graciliano Ramos', 'Romance', 27.00, 8),
('Memórias Póstumas de Brás Cubas', 'Machado de Assis', 'Romance', 28.00, 6),
('A Hora da Estrela', 'Clarice Lispector', 'Romance', 26.00, 4);