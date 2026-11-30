<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nome_negocio ?> - Sorveteria</title>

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
                        <a class="nav-link active" href="index.php">Início</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="produtos.php">Produtos</a>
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
        <!-- BANNER -->
        <section class="py-5 text-center">
            <div class="container">
                <h1 class="display-4 fw-bold">
                    Bem-vindo(a) à <?= $nome_negocio ?>! 🍦
                </h1>

                <p class="lead">
                    <?= $slogan ?>
                </p>

                <a href="produtos.php" class="btn btn-primary btn-lg">
                    Ver nossos sabores
                </a>
            </div>
        </section>

        <!-- SOBRE A SORVETERIA -->
        <section class="py-5 bg-light">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h2>Sobre a <?= $nome_negocio ?></h2>
                        <p>
                            A <?= $nome_negocio ?> é uma sorveteria criada para distribuir
                            sorvetes deliciosos, cremosos e feitos com muito amor.
                        </p>
                        <p>
                            Temos diferentes sabores para todos os gostos,
                            além de opções de acompanhamentos e sobremesas.
                        </p>
                    </div>

                    <div class="col-md-6">
                        <div class="card shadow">
                            <div class="card-body text-center">
                                <h3>🍨 Momentos mais doces</h3>
                                <p class="card-text">
                                    Venha experimentar nossos sabores e
                                    aproveitar um momento especial na <?= $nome_negocio ?>!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- DESTAQUES -->
        <section class="py-5">
            <div class="container">
                <h2 class="text-center mb-4">Sabores em destaque</h2>

                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <h3>🍫 Chocolate</h3>
                                <p>Cremoso e cheio de sabor para os amantes de chocolate!</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <h3>🍓 Morango</h3>
                                <p>Um sabor refrescante e perfeito para qualquer momento!</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body text-center">
                                <h3>🍪 Cookies</h3>
                                <p>Uma combinação cremosa com pedacinhos crocantes de cookies de chocolate!</p>
                            </div>
                        </div>
                    </div>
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