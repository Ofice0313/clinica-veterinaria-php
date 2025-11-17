<?php
$titulo = "Lista de Animais";
include VIEWS . '/Includes/header.php';
?>

<div class="container">
    <h1>🐾 Especies</h1>

    <div style="display:flex; align-items:center; gap:1rem;">
        <a class="btn" href="/especie/cadastrar">Nova Especie</a>
    </div>

    <!-- Div com os animais -->
    <div class="especie-lista mt-2">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nome</th>
                </tr>
            </thead>
            <tbody >
                <?php foreach($especies as $especie): ?>
                    <tr>
                        <td><?= $especie->Id ?></td>
                        <td><a class="link-edit" href="/especie/cadastrar?id=<?=$especie->Id ?>"> <?= htmlspecialchars($especie->Nome) ?></a></td>
                        <td><a class="btn btn-danger" href="/especie/delete?id=<?=$especie->Id ?>">Remover</a></td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</div>

<?php include VIEWS . '/Includes/footer.php'; ?>
