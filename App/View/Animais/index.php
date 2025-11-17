<?php
$titulo = "Lista de Animais";
include VIEWS . '/Includes/header.php';
?>

<div class="container">
    <h1>🐾 Nossos Animais</h1>

    <a class="btn" href="/animal/cadastrar">Novo Animal</a>
    
    <!-- Campo de pesquisa -->
    <form method="GET" action="/animal/pesquisar">
        <input type="text" name="q" placeholder="Pesquisar animal..." value="<?= $_GET['q'] ?? '' ?>">
        <button type="submit">🔍</button>
    </form>

    <!-- Usamos CSS global em /assets/css/style.css -->

    <!-- Div com os animais -->
    <div class="animais-lista">
        <?php if (!empty($animais)): ?>
            <?php foreach ($animais as $animal): ?>
                <div class="animal-card">
                    <img src="/<?= htmlspecialchars($animal->Imagem) ?>" alt="<?= htmlspecialchars($animal->Nome) ?>">
                    <div class="animal-card-content">
                        <h3><a class="animal-edit" href="/animal/cadastrar?id=<?= htmlspecialchars($animal->Id) ?>"><?= htmlspecialchars($animal->Nome) ?></a></h3>
                        <p><strong>Espécie:</strong> <?= htmlspecialchars($animal->NomeEspecie ?? 'Desconhecida') ?></p>
                        <p>Idade: <?= htmlspecialchars($animal->Idade) ?> anos</p>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhum animal encontrado.</p>
        <?php endif; ?>
    </div>
</div>

<?php include VIEWS . '/Includes/footer.php'; ?>
