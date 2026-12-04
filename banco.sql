CREATE DATABASE IF NOT EXISTS sugestao_filmes CHARACTER SET utf8mb4;
USE sugestao_filmes;
CREATE TABLE IF NOT EXISTS usuarios (id INT AUTO_INCREMENT PRIMARY KEY, nome VARCHAR(200) NOT NULL, email VARCHAR(200) NOT NULL UNIQUE, nascimento DATE NOT NULL, senha VARCHAR(64) NOT NULL);
CREATE TABLE IF NOT EXISTS pendente (id_usuario INT NOT NULL, id_amigo INT NOT NULL, PRIMARY KEY(id_usuario,id_amigo), FOREIGN KEY(id_usuario) REFERENCES usuarios(id), FOREIGN KEY(id_amigo) REFERENCES usuarios(id));
CREATE TABLE IF NOT EXISTS amigos (id_usuario INT NOT NULL, id_amigo INT NOT NULL, PRIMARY KEY(id_usuario,id_amigo), FOREIGN KEY(id_usuario) REFERENCES usuarios(id), FOREIGN KEY(id_amigo) REFERENCES usuarios(id));
CREATE TABLE IF NOT EXISTS filmes (id INT AUTO_INCREMENT PRIMARY KEY, id_usuario INT NOT NULL, nome VARCHAR(200) NOT NULL, descricao TEXT NOT NULL, foto VARCHAR(500) NOT NULL, link VARCHAR(500) NOT NULL, classificacao INT NOT NULL, nota_usuario DECIMAL(3,1) NOT NULL, FOREIGN KEY(id_usuario) REFERENCES usuarios(id));
CREATE TABLE IF NOT EXISTS curtidas (id_usuario INT NOT NULL, id_filme INT NOT NULL, PRIMARY KEY(id_usuario,id_filme), FOREIGN KEY(id_usuario) REFERENCES usuarios(id), FOREIGN KEY(id_filme) REFERENCES filmes(id));
CREATE TABLE IF NOT EXISTS comentarios (id INT AUTO_INCREMENT PRIMARY KEY, id_usuario INT NOT NULL, id_filme INT NOT NULL, comentario TEXT NOT NULL, FOREIGN KEY(id_usuario) REFERENCES usuarios(id), FOREIGN KEY(id_filme) REFERENCES filmes(id));
