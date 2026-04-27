-- banco.sql — Script de criação do banco de dados "tarefas"

CREATE DATABASE IF NOT EXISTS tarefas CHARACTER SET utf8 COLLATE utf8_general_ci;
USE tarefas;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS tarefas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    titulo VARCHAR(255) NOT NULL,
    descricao TEXT,
    status ENUM('pendente', 'concluida') NOT NULL DEFAULT 'pendente',
    criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Usuário de teste: usuario="admin", senha=MD5("123456")
INSERT INTO usuarios (usuario, senha)
VALUES ('admin', MD5('123456'))
ON DUPLICATE KEY UPDATE usuario = usuario;
