CREATE DATABASE Clinic;

USE Clinic;

CREATE TABLE Especie (
	Id INT PRIMARY KEY AUTO_INCREMENT,
    Nome VARCHAR(50)
);

CREATE TABLE Animal (
	Id INT PRIMARY KEY AUTO_INCREMENT,
    Nome VARCHAR(50),
    Especie_id INT,
    Raca VARCHAR(50),
    Idade INT,
    Sexo VARCHAR(10),
    Tutor VARCHAR(50),
    Imagem VARCHAR(100),
    FOREIGN KEY(Especie_id) REFERENCES Especie(Id)
);

