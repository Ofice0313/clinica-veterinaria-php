<?php
$titulo = "Cadastrar Animal";
include VIEWS . '/Includes/header.php';
?>

<h1>🐶 Cadastrar Animal</h1>

<form action="/animal/cadastrar" method="POST" enctype="multipart/form-data">
    <label>Nome:</label>
    <input type="text" value="<?= $model->Nome ?>"  name="nome" required>

    <label>Espécie:</label>
    <select name="especie_id" required>
        <option value="">-- Selecione --</option>
        <?php foreach ($especie_id as $esp): ?>
            <option value="<?= $esp->Id ?>"><?= $esp->Nome ?></option>
        <?php endforeach; ?>
    </select>

    <label>Idade:</label>
    <input type="number" value="<?= $model->Idade ?>" name="idade" id="idade">

    <label>Raça:</label>
    <input type="text" name="raca" id="raca" value="<?= $model->Raca ?> " > 

    <label for="">Sexo do Animal</label>
    <select name="sexo" id="sexo" required >
        <option value="Fêmea">Fêmea</option>
        <option value="Macho">Macho</option>
    </select>

    <label for="">Dono do Animal</label>
    <input type="text" name="tutor" id="tutor" value="<?= $model->Tutor ?>" >
    <label>Foto:</label>
    <input type="file" name="imagem" id="imagem" value="<?= $model->Imagem ?>">



    <button type="submit">Salvar</button>
</form>

<?php include VIEWS . '/Includes/footer.php'; ?>
