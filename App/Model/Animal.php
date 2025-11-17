<?php

namespace App\Model;

use App\DAO\AnimalDAO;

class Animal
{
    public $Id, $Nome, $Especie_id, $Raca, $Idade, $Sexo, $Tutor, $Imagem;

    // Nome da espécie (preenchido via JOIN no DAO)
    public $NomeEspecie;

    public function save() : Animal 
    {
        return (new AnimalDAO())->save($this);
    }

    public function getById(int $id) : ?Animal
    {
        return (new AnimalDAO())->selectById($id);
    }

    public function getAll() : array
    {
        return (new AnimalDAO())->select();
    }

    public function delete($id) : bool 
    {
        return (new AnimalDAO())->delete($id);
    }
}