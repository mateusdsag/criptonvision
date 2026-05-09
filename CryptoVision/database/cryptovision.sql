CREATE DATABASE cryptovision;
USE cryptovision;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(120),
    email VARCHAR(120),
    senha VARCHAR(255)
);
