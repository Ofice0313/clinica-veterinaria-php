<?php

namespace App\Controller;

use App\Model\Especie;

class EspecieController
{

    public static function index() : void 
    {
        $model = new Especie();
        $especies = $model->getAll();

        include VIEWS . '/Especie/index.php';
    }

    public static function cadastrar() : void 
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
           $model = new Especie();
           $model->Id = !empty($_POST['id']) ? $_POST['id'] : null; 
           $model->Nome = $_POST['nome'];

           $model->save();

           header('Location: /especies');
        }else
        {
            $model = new Especie();
            if(isset($_GET['id']))
            {
                $model = $model->getById( (int) $_GET['id']);
            }

            include VIEWS . '/Especie/formulario.php';
        }
    }

    public static function listar() : void
    {
        $especie = new Especie();
        $lista = $especie->getAll();

        include VIEWS . '/Especie/index.php';
    }

    public static function delete() : void 
    {
        $especie = new Especie();

        $especie->delete((int) $_GET['id']);

        header('Location: /especies');
    }
}