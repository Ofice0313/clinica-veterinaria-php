<?php
$titulo = isset($model) && !empty($model->Id) ? "Editar Espécie" : "Cadastrar Espécie";
include VIEWS . '/Includes/header.php';
?>

<div class="container">
    <h1>🐶 <?= $titulo ?></h1>

    <form action="/especie/cadastrar" method="POST" class="form-specie">
        <!-- Hidden id para permitir update -->
        <input type="hidden" name="id" value="<?= $model->Id ?? '' ?>">

        <label for="nome">Nome:</label>
        <input id="nome" type="text" value="<?= htmlspecialchars($model->Nome ?? '', ENT_QUOTES) ?>" name="nome" required>

        <button class="btn" type="submit">Salvar</button>
    </form>
</div>

<?php include VIEWS . '/Includes/footer.php'; ?>
