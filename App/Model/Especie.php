<?php 

namespace App\Model;
use App\DAO\EspecieDAO;

class Especie
{
    public $Id, $Nome;

    public function save() : Especie
    {
        return (new EspecieDAO())->save($this);
    }

    public function getById(int $id) : ?Especie
    {
        return (new EspecieDAO())->selectById($id);
    }

    public function getAll() : array
    {
        return (new EspecieDAO())->select();
    }

    public function delete($id) : bool 
    {
        return (new EspecieDAO())->delete($id);
    }

}