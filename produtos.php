<?php
require_once 'config.php';

$produtos = [
    [
        "nome" => "🍫 Chocolate",
        "descricao" => "Sorvete cremoso de chocolate, perfeito para quem ama um sabor intenso e tradicional.",
        "preco" => "R$ 5,00 (1 bola)",
        "disponivel" => true
    ],
    [
        "nome" => "🍓 Morango",
        "descricao" => "Uma opção refrescante com o delicioso sabor de morango.",
        "preco" => "R$ 5,00 (1 bola)",
        "disponivel" => true
    ],
    [
        "nome" => "🍪 Cookies",
        "descricao" => "Sorvete cremoso acompanhado de deliciosos pedaços de cookies.",
        "preco" => "R$ 6,00 (1 bola)",
        "disponivel" => false
    ],
    [
        "nome" => "🍦 Baunilha",
        "descricao" => "Um sabor clássico, suave e cremoso para qualquer ocasião.",
        "preco" => "R$ 5,00 (1 bola)",
        "disponivel" => true
    ],
    [
        "nome" => "🍷 Açaí",
        "descricao" => "Um tipo de sorvete diferente dos normais onde cada pessoa escolhe seu complemento.",
        "preco" => "A partir de R$ 12,00",
        "disponivel" => true
    ],
    [
        "nome" => "🍫 Brigadeiro",
        "descricao" => "Uma combinação cremosa inspirada no tradicional brigadeiro.",
        "preco" => "R$ 6,00 (1 bola)",
        "disponivel" => true
    ],
    [
        "nome" => "🍃🍫 Menta com Chocolate",
        "descricao" => "Uma combinação refrescante e saborosa junto com o sabor de chocolate.",
        "preco" => "R$ 6,00 (1 bola)",
        "disponivel" => false
    ],
    [
        "nome" => "🥚 Kinder",
        "descricao" => "Um sabor comemorativo e especial em parceria com a Kinder.",
        "preco" => "R$ 7,00 (1 bola)",
        "disponivel" => true
    ],
    [
        "nome" => "🍭 Chiclete",
        "descricao" => "Um sabor divertido, doce e marcante, perfeito para quem gosta de novidades!",
        "preco" => "R$ 5,50 (1 bola)",
        "disponivel" => true
    ]
];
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
                                        <p class="fw-bold mb-2"><?= $produto['preco'] ?></p>
                                        <?php if ($produto['disponivel']): ?>
                                            <span class="badge bg-success fs-6">Em estoque</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger fs-6">Esgotado</span>
                                        <?php endif; ?>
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