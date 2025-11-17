<?php 

namespace App\Controller;

use App\Model\Animal;
use App\Model\Especie;

class AnimalController 
{

    public static function index() : void 
    {
        $model = new Animal();
        $animais = $model->getAll();

        include VIEWS . '/Animais/index.php';
    }
    public static function cadastrar() : void 
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST')
        {
           $model = new Animal();
           $model->Id = !empty($_POST['id']) ? $_POST['id'] : null; 
           $model->Nome = $_POST['nome'];
           $model->Especie_id = $_POST['especie_id'];
           $model->Raca = $_POST['raca'];
           $model->Idade = $_POST['idade'];
           $model->Sexo = $_POST['sexo'];
           $model->Tutor = $_POST['tutor'];

           if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
                $pasta = "uploads/";
                if (!is_dir($pasta)) mkdir($pasta, 0777, true);

                $nome_arquivo = basename($_FILES['imagem']['name']);
                $caminho_final = $pasta . time() . "_" . $nome_arquivo;

                move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho_final);

                $model->Imagem = $caminho_final;
            } else {
                $model->Imagem = null; // caso não envie imagem
            }

           $model->save();

           header('Location: /index');
        }else
        {
            $especies = new Especie();
            $especie_id = $especies->getAll();
            $model = new Animal();
            if(isset($_GET['id']))
            {
                $model = $model->getById( (int) $_GET['id']);
            }

            include VIEWS . '/Animais/formulario.php';
        }
    }
    
    public static function delete() : void
    {
        $model = new Animal();
        if (isset($_GET['id'])) {
            $model->delete((int) $_GET['id']);
        }

        header('Location: /index');
    }
}