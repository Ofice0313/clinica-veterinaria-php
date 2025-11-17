<?php

namespace App\DAO;

use App\Model\Animal;

final class AnimalDAO extends DAO
{
    public function __construct()
    {
        parent::__construct();
    }

    public function save(Animal $model) : Animal
    {
        return ($model->Id == null) ? $this->insert($model) : $this->update($model);
    }

    public function insert(Animal $model) : Animal
    {
        $sql = "INSERT INTO animal(nome, especie_id, raca, idade, sexo, tutor, imagem) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = parent::$conn->prepare($sql);
        $stmt->bindValue(1, $model->Nome);
        $stmt->bindValue(2, $model->Especie_id);
        $stmt->bindValue(3, $model->Raca);
        $stmt->bindValue(4, $model->Idade);
        $stmt->bindValue(5, $model->Sexo);
        $stmt->bindValue(6, $model->Tutor);
        $stmt->bindValue(7, $model->Imagem);
        $stmt->execute();

        $model->Id = parent::$conn->lastInsertId();

        return $model;
    }

    public function update(Animal $model) : Animal
    {
        $sql = "UPDATE animal SET nome=?, especie_id=?, raca=?, idade=?, sexo=?, tutor=?, imagem=?  WHERE id=? ";

        $stmt = parent::$conn->prepare($sql);

        $stmt->bindValue(1, $model->Nome);
        $stmt->bindValue(2, $model->Especie_id);
        $stmt->bindValue(3, $model->Raca);
        $stmt->bindValue(4, $model->Idade);
        $stmt->bindValue(5, $model->Sexo);
        $stmt->bindValue(6, $model->Tutor);
        $stmt->bindValue(7, $model->Imagem);
        $stmt->bindValue(8, $model->Id);
        $stmt->execute();

        return $model;
    }

    public function selectById(int $id) : ?Animal
    {
        $sql = "SELECT animal.*, especie.nome AS NomeEspecie FROM animal LEFT JOIN especie ON animal.especie_id = especie.id WHERE animal.id=? ";

        $stmt = parent::$conn->prepare($sql);

        $stmt->bindValue(1, $id);
        $stmt->execute();

        return $stmt->fetchObject("App\Model\Animal");
    }

    public function select() : array
    {
        $sql = "SELECT animal.*, especie.nome AS NomeEspecie FROM animal LEFT JOIN especie ON animal.especie_id = especie.id ";

        $stmt = parent::$conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(DAO::FETCH_CLASS, "App\\Model\\Animal");
    }

    public function delete(int $id) : bool
    {
        $sql = "DELETE FROM animal WHERE id=? ";

        $stmt = parent::$conn->prepare($sql);
        $stmt->bindValue(1, $id);
        return $stmt->execute();
    }
}