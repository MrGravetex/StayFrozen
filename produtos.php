<?php
require_once 'config.php';
require_once 'conexao.php';

// Recebe o texto da pesquisa
$busca = trim($_GET['busca'] ?? '');

try {

    if ($busca !== '') {
        // Pesquisa pelo nome ou pela categoria
        $sql = "SELECT * FROM produtos
                WHERE nome LIKE :nome
                OR categoria LIKE :categoria
                ORDER BY id ASC";

        $stmt = $pdo->prepare($sql);

        $pesquisa = "%$busca%";

        $stmt->execute([
            ':nome' => $pesquisa,
            ':categoria' => $pesquisa
        ]);

    } else {
        // Mostra todos os produtos quando não há pesquisa
        $sql = "SELECT * FROM produtos ORDER BY id ASC";
        $stmt = $pdo->query($sql);
    }

    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $erro) {
    die("Erro ao buscar produtos: " . $erro->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produtos - <?= $nome_negocio ?></title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS próprio -->
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php">
                🍦 <?= $nome_negocio ?>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="produtos.php">Produtos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contato.php">Contato</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- CONTEÚDO PRINCIPAL -->
    <main>
        <!-- TÍTULO -->
        <section class="py-5 text-center">
            <div class="container">
                <h1 class="display-5 fw-bold">Nossos Sorvetes 🍨</h1>
                <p class="lead">Confira alguns dos sabores favoritos da <?= $nome_negocio ?>.</p>
            </div>
        </section>

        <!-- CARDS DOS PRODUTOS DINÂMICOS -->
        <section class="pb-5">
            <div class="container">
                <h2 class="text-center mb-4">Sabores em destaque</h2>
                
                <form action="produtos.php" method="GET" class="mb-4">
                    <div class="input-group">

                        <input
                            type="text"
                            name="busca"
                            class="form-control"
                            placeholder="Pesquisar por nome ou categoria..."
                            value="<?= htmlspecialchars($busca, ENT_QUOTES, 'UTF-8') ?>"
                        >

                        <button type="submit" class="btn btn-primary">
                            Pesquisar
                        </button>

                        <a href="produtos.php" class="btn btn-secondary">
                            Limpar
                        </a>

                    </div>
                </form>
                
                <div class="row g-4">
                    <?php foreach ($produtos as $produto): ?>
                        <div class="col-md-4">
                            <div class="card h-100 shadow-sm">
                                <div class="card-body text-center d-flex flex-column justify-content-between">
                                    <div>
                                        <h3 class="card-title"><?= $produto['nome'] ?></h3>
                                        <p class="card-text"><?= $produto['descricao'] ?></p>
                                    </div>
                                    <div class="mt-3">
                                        <p class="fw-bold mb-2">
                                            R$ <?= number_format((float)$produto['preco'], 2, ',', '.') ?>
                                        </p>

                                        <?php if ((int)$produto['disponivel'] === 1): ?>
                                            <span class="badge bg-success fs-6">Em estoque</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger fs-6">Esgotado</span>
                                        <?php endif; ?>

                                        <div class="mt-3">
                                            <a href="editar_produto.php?id=<?= (int)$produto['id'] ?>"
                                            class="btn btn-warning">
                                                Editar produto
                                            </a>

                                            <form action="excluir_produto.php" method="POST"
                                                onsubmit="return confirm('Tem certeza que deseja excluir este produto?');"
                                                class="mt-2">

                                                <input type="hidden" name="id"
                                                    value="<?= (int)$produto['id'] ?>">

                                                <button type="submit" class="btn btn-danger">
                                                    Excluir produto
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- TABELA DE PREÇOS -->
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center mb-4">Tabela de preços</h2>

                <div class="table-responsive">
                    <table class="table table-striped table-hover table-bordered text-center">
                        <thead class="table-dark">
                            <tr>
                                <th>Produto</th>
                                <th>Tamanho</th>
                                <th>Preço</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Sorvete</td><td>1 bola</td><td>R$ 5,00</td></tr>
                            <tr><td>Sorvete</td><td>2 bolas</td><td>R$ 10,00</td></tr>
                            <tr><td>Sorvete</td><td>3 bolas</td><td>R$ 15,00</td></tr>
                            <tr><td>Açaí</td><td>300 ml</td><td>R$ 12,00</td></tr>
                            <tr><td>Açaí</td><td>500 ml</td><td>R$ 16,00</td></tr>
                            <tr><td>Açaí</td><td>700 ml</td><td>R$ 20,00</td></tr>
                            <tr><td>Milk-shake</td><td>400 ml</td><td>R$ 16,00</td></tr>
                            <tr><td>Milk-shake</td><td>500 ml</td><td>R$ 18,00</td></tr>
                            <tr><td>Milk-shake</td><td>700 ml</td><td>R$ 20,00</td></tr>
                            <tr><td>Milk-shake</td><td>1 L</td><td>R$ 25,00</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </main>

    <!-- RODAPÉ -->
    <footer class="bg-dark text-white text-center py-3">
        <p class="mb-1">
            © 2026 <?= $nome_negocio ?> - Sorveteria Kenui & Vyctor Gabriell
        </p>
        <small>Contato: <?= $contato ?></small>
    </footer>

    <!-- JavaScript do Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>