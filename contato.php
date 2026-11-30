<?php
require_once 'config.php';

$erro = "";
$sucesso = false;
$resumo_pedido = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $pedido = trim($_POST['pedido'] ?? '');
    $mensagem = trim($_POST['mensagem'] ?? '');
    $novidades = isset($_POST['novidades']) ? 'Sim' : 'Não';

    // Validação dos 4 campos principais obrigatórios
    if (empty($nome) || empty($email) || empty($telefone) || empty($pedido)) {
        $erro = "Por favor, preencha todos os campos obrigatórios (Nome, E-mail, Telefone e Tipo de Pedido).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = "Por favor, digite um endereço de e-mail válido.";
    } else {
        // Monta os dados básicos
        $resumo_pedido['Nome'] = htmlspecialchars($nome);
        $resumo_pedido['E-mail'] = htmlspecialchars($email);
        $resumo_pedido['Telefone'] = htmlspecialchars($telefone);

        // Valida e captura os detalhes conforme o tipo de pedido
        if ($pedido === 'sorvete') {
            $bolas = $_POST['bolas_sorvete'] ?? '';
            $sabor = $_POST['sabor_sorvete'] ?? '';
            if (empty($bolas) || empty($sabor)) {
                $erro = "Para pedir Sorvete, escolha a quantidade de bolas e o sabor.";
            } else {
                $frutas = $_POST['frutas_sorvete'] ?? [];
                $complementos = $_POST['complementos_sorvete'] ?? [];
                $caldas = $_POST['caldas_sorvete'] ?? [];

                $resumo_pedido['Pedido'] = "Sorvete ({$bolas} bola(s) - Sabor: " . ucfirst($sabor) . ")";
                $resumo_pedido['Frutas'] = !empty($frutas) ? implode(', ', $frutas) : 'Nenhuma';
                $resumo_pedido['Complementos'] = !empty($complementos) ? implode(', ', $complementos) : 'Nenhum';
                $resumo_pedido['Caldas'] = !empty($caldas) ? implode(', ', $caldas) : 'Nenhuma';
            }
        } elseif ($pedido === 'acai') {
            $tamanho = $_POST['tamanho_acai'] ?? '';
            if (empty($tamanho)) {
                $erro = "Para pedir Açaí, escolha o tamanho.";
            } else {
                $frutas = $_POST['frutas_acai'] ?? [];
                $complementos = $_POST['complementos_acai'] ?? [];
                $caldas = $_POST['caldas_acai'] ?? [];

                $resumo_pedido['Pedido'] = "Açaí ({$tamanho})";
                $resumo_pedido['Frutas'] = !empty($frutas) ? implode(', ', $frutas) : 'Nenhuma';
                $resumo_pedido['Complementos'] = !empty($complementos) ? implode(', ', $complementos) : 'Nenhum';
                $resumo_pedido['Caldas'] = !empty($caldas) ? implode(', ', $caldas) : 'Nenhuma';
            }
        } elseif ($pedido === 'milkshake') {
            $tamanho = $_POST['tamanho_milkshake'] ?? '';
            $sabor = $_POST['sabor_milkshake'] ?? '';
            if (empty($tamanho) || empty($sabor)) {
                $erro = "Para pedir Milk-shake, escolha o tamanho e o sabor.";
            } else {
                $frutas = $_POST['frutas_milkshake'] ?? [];
                $complementos = $_POST['complementos_milkshake'] ?? [];
                $caldas = $_POST['caldas_milkshake'] ?? [];

                $resumo_pedido['Pedido'] = "Milk-shake ({$tamanho} - Sabor: " . ucfirst($sabor) . ")";
                $resumo_pedido['Frutas'] = !empty($frutas) ? implode(', ', $frutas) : 'Nenhuma';
                $resumo_pedido['Complementos'] = !empty($complementos) ? implode(', ', $complementos) : 'Nenhum';
                $resumo_pedido['Caldas'] = !empty($caldas) ? implode(', ', $caldas) : 'Nenhuma';
            }
        } elseif ($pedido === 'outro') {
            $detalhe = trim($_POST['detalhe_outro'] ?? '');
            if (empty($detalhe)) {
                $erro = "Descreva o que você gostaria de pedir na opção 'Outro'.";
            } else {
                $resumo_pedido['Pedido'] = "Outro: " . htmlspecialchars($detalhe);
            }
        }

        if (empty($erro)) {
            $resumo_pedido['Observações'] = !empty($mensagem) ? htmlspecialchars($mensagem) : 'Nenhuma';
            $resumo_pedido['Receber novidades'] = $novidades;
            $sucesso = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contato - <?= $nome_negocio ?></title>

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
                        <a class="nav-link" href="produtos.php">Produtos</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contato.php">Contato</a>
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
                <h1 class="display-5 fw-bold">Entre em contato 🍦</h1>
                <p class="lead">Faça seu pedido ou envie uma mensagem para a <?= $nome_negocio ?>.</p>
            </div>
        </section>

        <!-- FORMULÁRIO -->
        <section class="pb-5">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card shadow">
                            <div class="card-body p-4">
                                <h2 class="card-title text-center mb-4">Formulário de contato e pedidos</h2>

                                <!-- MENSAGEM DE ERRO DO PHP -->
                                <?php if (!empty($erro)): ?>
                                    <div class="alert alert-danger" role="alert">
                                        <strong>Atenção:</strong> <?= $erro ?>
                                    </div>
                                <?php endif; ?>

                                <!-- MENSAGEM DE SUCESSO E DADOS RECEBIDOS -->
                                <?php if ($sucesso): ?>
                                    <div class="alert alert-success" role="alert">
                                        <h4 class="alert-heading">Pedido enviado com sucesso! 🍦</h4>
                                        <p>Obrigado por escolher a <?= $nome_negocio ?>! Confira os dados recebidos:</p>
                                        <hr>
                                        <ul class="mb-0">
                                            <?php foreach ($resumo_pedido as $chave => $valor): ?>
                                                <li><strong><?= $chave ?>:</strong> <?= $valor ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>

                                <form id="formContato" method="POST" action="contato.php">

                                    <!-- NOME E E-MAIL -->
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="nome" class="form-label">Nome completo *</label>
                                            <input type="text" class="form-control" id="nome" name="nome" placeholder="Digite seu nome">
                                        </div>

                                        <div class="col-md-6 mb-3">
                                            <label for="email" class="form-label">E-mail *</label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Digite seu e-mail">
                                        </div>
                                    </div>

                                    <!-- TELEFONE -->
                                    <div class="mb-3">
                                        <label for="telefone" class="form-label">Telefone *</label>
                                        <input type="tel" class="form-control" id="telefone" name="telefone" placeholder="(00) 00000-0000">
                                    </div>

                                    <!-- TIPO DE PEDIDO -->
                                    <div class="mb-3">
                                        <label for="pedido" class="form-label">O que você deseja? *</label>
                                        <select class="form-select" id="pedido" name="pedido" onchange="mostrarOpcoes()">
                                            <option value="">Selecione uma opção</option>
                                            <option value="sorvete">🍦 Sorvete</option>
                                            <option value="acai">🥣 Açaí</option>
                                            <option value="milkshake">🥤 Milk-shake</option>
                                            <option value="outro">Outro</option>
                                        </select>

                                        <!-- OPÇÕES PARA OUTRO PEDIDO -->
                                        <div id="opcoesOutro" class="mt-3 d-none">
                                            <label for="detalheOutro" class="form-label">Descreva seu pedido</label>
                                            <textarea class="form-control" id="detalheOutro" name="detalhe_outro" rows="3" placeholder="Conte o que você gostaria de pedir..."></textarea>
                                        </div>
                                    </div>

                                    <!-- OPÇÕES DO SORVETE -->
                                    <div id="opcoesSorvete" class="mb-3 d-none border rounded p-3 bg-light">
                                        <h4 class="mb-3">🍦 Personalize seu sorvete</h4>

                                        <div class="mb-3">
                                            <label for="bolasSorvete" class="form-label">Quantidade de bolas</label>
                                            <select class="form-select" id="bolasSorvete" name="bolas_sorvete">
                                                <option value="">Escolha a quantidade</option>
                                                <option value="1">1 bola - R$ 5,00</option>
                                                <option value="2">2 bolas - R$ 10,00</option>
                                                <option value="3">3 bolas - R$ 15,00</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="saborSorvete" class="form-label">Sabor do sorvete</label>
                                            <select class="form-select" id="saborSorvete" name="sabor_sorvete">
                                                <option value="">Escolha o sabor</option>
                                                <option value="chocolate">Chocolate</option>
                                                <option value="morango">Morango</option>
                                                <option value="baunilha">Baunilha</option>
                                                <option value="cookies">Cookies</option>
                                                <option value="brigadeiro">Brigadeiro</option>
                                                <option value="manga">Manga</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍓 Frutas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteBanana" name="frutas_sorvete[]" value="Banana">
                                                <label class="form-check-label" for="sorveteBanana">Banana</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteMorango" name="frutas_sorvete[]" value="Morango">
                                                <label class="form-check-label" for="sorveteMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteUva" name="frutas_sorvete[]" value="Uva">
                                                <label class="form-check-label" for="sorveteUva">Uva</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteManga" name="frutas_sorvete[]" value="Manga">
                                                <label class="form-check-label" for="sorveteManga">Manga</label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍫 Complementos</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteGranola" name="complementos_sorvete[]" value="Granola">
                                                <label class="form-check-label" for="sorveteGranola">Granola</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteLeiteNinho" name="complementos_sorvete[]" value="Leite Ninho">
                                                <label class="form-check-label" for="sorveteLeiteNinho">Leite Ninho</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorvetePacoca" name="complementos_sorvete[]" value="Paçoca">
                                                <label class="form-check-label" for="sorvetePacoca">Paçoca</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteConfete" name="complementos_sorvete[]" value="Confete">
                                                <label class="form-check-label" for="sorveteConfete">Confete</label>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label d-block">🍯 Caldas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteCaldaChocolate" name="caldas_sorvete[]" value="Chocolate">
                                                <label class="form-check-label" for="sorveteCaldaChocolate">Chocolate</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteCaldaMorango" name="caldas_sorvete[]" value="Morango">
                                                <label class="form-check-label" for="sorveteCaldaMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="sorveteCaldaCaramelo" name="caldas_sorvete[]" value="Caramelo">
                                                <label class="form-check-label" for="sorveteCaldaCaramelo">Caramelo</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- OPÇÕES DO AÇAÍ -->
                                    <div id="opcoesAcai" class="mb-3 d-none border rounded p-3 bg-light">
                                        <h4 class="mb-3">🥣 Personalize seu açaí</h4>

                                        <div class="mb-3">
                                            <label for="tamanhoAcai" class="form-label">Tamanho do açaí</label>
                                            <select class="form-select" id="tamanhoAcai" name="tamanho_acai">
                                                <option value="">Escolha o tamanho</option>
                                                <option value="300ml">300 ml - R$ 12,00</option>
                                                <option value="500ml">500 ml - R$ 16,00</option>
                                                <option value="700ml">700 ml - R$ 20,00</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍓 Frutas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiBanana" name="frutas_acai[]" value="Banana">
                                                <label class="form-check-label" for="acaiBanana">Banana</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiMorango" name="frutas_acai[]" value="Morango">
                                                <label class="form-check-label" for="acaiMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiUva" name="frutas_acai[]" value="Uva">
                                                <label class="form-check-label" for="acaiUva">Uva</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiManga" name="frutas_acai[]" value="Manga">
                                                <label class="form-check-label" for="acaiManga">Manga</label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍫 Complementos</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiGranola" name="complementos_acai[]" value="Granola">
                                                <label class="form-check-label" for="acaiGranola">Granola</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiLeiteNinho" name="complementos_acai[]" value="Leite Ninho">
                                                <label class="form-check-label" for="acaiLeiteNinho">Leite Ninho</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiPacoca" name="complementos_acai[]" value="Paçoca">
                                                <label class="form-check-label" for="acaiPacoca">Paçoca</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiConfete" name="complementos_acai[]" value="Confete">
                                                <label class="form-check-label" for="acaiConfete">Confete</label>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label d-block">🍯 Caldas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiCaldaChocolate" name="caldas_acai[]" value="Chocolate">
                                                <label class="form-check-label" for="acaiCaldaChocolate">Chocolate</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiCaldaMorango" name="caldas_acai[]" value="Morango">
                                                <label class="form-check-label" for="acaiCaldaMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="acaiCaldaCaramelo" name="caldas_acai[]" value="Caramelo">
                                                <label class="form-check-label" for="acaiCaldaCaramelo">Caramelo</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- OPÇÕES DO MILK-SHAKE -->
                                    <div id="opcoesMilkshake" class="mb-3 d-none border rounded p-3 bg-light">
                                        <h4 class="mb-3">🥤 Personalize seu milk-shake</h4>

                                        <div class="mb-3">
                                            <label for="tamanhoMilkshake" class="form-label">Tamanho do milk-shake</label>
                                            <select class="form-select" id="tamanhoMilkshake" name="tamanho_milkshake">
                                                <option value="">Escolha o tamanho</option>
                                                <option value="400ml">400 ml - R$ 16,00</option>
                                                <option value="500ml">500 ml - R$ 18,00</option>
                                                <option value="700ml">700 ml - R$ 20,00</option>
                                                <option value="1l">1 L - R$ 25,00</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label for="saborMilkshake" class="form-label">Sabor do milk-shake</label>
                                            <select class="form-select" id="saborMilkshake" name="sabor_milkshake">
                                                <option value="">Escolha o sabor</option>
                                                <option value="chocolate">Chocolate</option>
                                                <option value="morango">Morango</option>
                                                <option value="baunilha">Baunilha</option>
                                                <option value="cookies">Cookies</option>
                                                <option value="brigadeiro">Brigadeiro</option>
                                            </select>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍓 Frutas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkBanana" name="frutas_milkshake[]" value="Banana">
                                                <label class="form-check-label" for="milkBanana">Banana</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkMorango" name="frutas_milkshake[]" value="Morango">
                                                <label class="form-check-label" for="milkMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkManga" name="frutas_milkshake[]" value="Manga">
                                                <label class="form-check-label" for="milkManga">Manga</label>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label d-block">🍫 Complementos</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkGranulado" name="complementos_milkshake[]" value="Granulado">
                                                <label class="form-check-label" for="milkGranulado">Granulado</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkLeiteNinho" name="complementos_milkshake[]" value="Leite Ninho">
                                                <label class="form-check-label" for="milkLeiteNinho">Leite Ninho</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkPacoca" name="complementos_milkshake[]" value="Paçoca">
                                                <label class="form-check-label" for="milkPacoca">Paçoca</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkConfete" name="complementos_milkshake[]" value="Confete">
                                                <label class="form-check-label" for="milkConfete">Confete</label>
                                            </div>
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label d-block">🍯 Caldas</label>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkCaldaChocolate" name="caldas_milkshake[]" value="Chocolate">
                                                <label class="form-check-label" for="milkCaldaChocolate">Chocolate</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkCaldaMorango" name="caldas_milkshake[]" value="Morango">
                                                <label class="form-check-label" for="milkCaldaMorango">Morango</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="checkbox" id="milkCaldaCaramelo" name="caldas_milkshake[]" value="Caramelo">
                                                <label class="form-check-label" for="milkCaldaCaramelo">Caramelo</label>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- MENSAGEM -->
                                    <div class="mb-3">
                                        <label for="mensagem" class="form-label">Observações</label>
                                        <textarea class="form-control" id="mensagem" name="mensagem" rows="4" placeholder="Digite alguma observação sobre seu pedido..."></textarea>
                                    </div>

                                    <!-- ACEITE -->
                                    <div class="mb-3 form-check">
                                        <input type="checkbox" class="form-check-input" id="novidades" name="novidades">
                                        <label class="form-check-label" for="novidades">
                                            Quero receber novidades e promoções da <?= $nome_negocio ?>.
                                        </label>
                                    </div>

                                    <!-- BOTÕES -->
                                    <div class="text-center">
                                        <button type="submit" class="btn btn-primary btn-lg">Enviar pedido</button>
                                        <button type="reset" class="btn btn-secondary btn-lg">Limpar</button>
                                    </div>

                                </form>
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

    <script>
        function mostrarOpcoes() {
            const pedido = document.getElementById("pedido").value;

            document.getElementById("opcoesOutro").classList.add("d-none");
            document.getElementById("opcoesSorvete").classList.add("d-none");
            document.getElementById("opcoesAcai").classList.add("d-none");
            document.getElementById("opcoesMilkshake").classList.add("d-none");

            if (pedido === "sorvete") {
                document.getElementById("opcoesSorvete").classList.remove("d-none");
            } else if (pedido === "acai") {
                document.getElementById("opcoesAcai").classList.remove("d-none");
            } else if (pedido === "milkshake") {
                document.getElementById("opcoesMilkshake").classList.remove("d-none");
            } else if (pedido === "outro") {
                document.getElementById("opcoesOutro").classList.remove("d-none");
            }
        }

        document.getElementById("formContato").addEventListener("reset", function () {
            setTimeout(mostrarOpcoes, 0);
        });
    </script>
</body>

</html>