<?php 

namespace App\DAO;
use App\Model\Especie;

final class EspecieDAO extends DAO 
{

    public function __construct()
    {
        parent::__construct();
    }

    public function save(Especie $model) : Especie
    {
        return ($model->Id == null) ? $this->insert($model) : $this->update($model);
    }

    public function insert(Especie $model) : Especie
    {
        $sql = "INSERT INTO especie (nome) VALUES (?) ";
        $stmt = parent::$conn->prepare($sql);
        $stmt->bindValue(1, $model->Nome);
        $stmt->execute();

        $model->Id = parent::$conn->lastInsertId();

        return $model;
    }

    public function update(Especie $model) : Especie
    {
        $sql = "UPDATE especie SET nome=? WHERE id=? ";

        $stmt = parent::$conn->prepare($sql);

        $stmt->bindValue(1, $model->Nome);
        $stmt->bindValue(2, $model->Id);
        $stmt->execute();

        return $model;
    }

    public function selectById(int $id) : ?Especie
    {
        $sql = "SELECT * FROM especie WHERE id=? ";

        $stmt = parent::$conn->prepare($sql);

        $stmt->bindValue(1, $id);
        $stmt->execute();

        return $stmt->fetchObject("App\Model\Especie");
    }

    public function select() : array
    {
        $sql = "SELECT * FROM especie ";

        $stmt = parent::$conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(DAO::FETCH_CLASS, "App\Model\Especie");
    }

    public function delete(int $id) : bool
    {
        $sql = "DELETE FROM especie WHERE id=? ";

        $stmt = parent::$conn->prepare($sql);
        $stmt->bindValue(1, $id);
        return $stmt->execute();
    }
}