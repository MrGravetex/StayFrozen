
<?php
require_once 'conexao.php';

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nome = trim($_POST["nome"]);
    $descricao = trim($_POST["descricao"]);
    $preco = $_POST["preco"];
    $categoria = trim($_POST["categoria"]);
    $disponivel = $_POST["disponivel"];

    if ($nome === "" || $categoria === "" || !is_numeric($preco) || $preco < 0) {
        $mensagem = "Preencha os campos corretamente.";
    } else {

        try {
            $sql = "INSERT INTO produtos
                    (nome, descricao, preco, disponivel, categoria)
                    VALUES
                    (:nome, :descricao, :preco, :disponivel, :categoria)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nome" => $nome,
                ":descricao" => $descricao,
                ":preco" => $preco,
                ":disponivel" => $disponivel,
                ":categoria" => $categoria
            ]);

            $mensagem = "Produto cadastrado com sucesso!";

        } catch (PDOException $erro) {
            $mensagem = "Erro ao cadastrar produto.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar produto - Stay Frozen</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilo.css">
</head>

<body>

    <nav class="navbar navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="produtos.php">
                🍦 Stay Frozen
            </a>
            <a href="produtos.php" class="btn btn-outline-light">
                Voltar aos produtos
            </a>
        </div>
    </nav>

    <main class="container py-5">

        <h1 class="text-center mb-4">Cadastrar produto 🍨</h1>

        <?php if ($mensagem !== ""): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-7">

                <form method="POST" class="card card-body shadow-sm">

                    <div class="mb-3">
                        <label class="form-label">Nome do produto</label>
                        <input type="text" name="nome" class="form-control" maxlength="100" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preço (R$)</label>
                        <input type="number" name="preco" class="form-control"
                               min="0" step="0.01" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <select name="categoria" class="form-select" required>
                            <option value="">Selecione uma categoria</option>
                            <option value="Sorvete">Sorvete</option>
                            <option value="Açaí">Açaí</option>
                            <option value="Milk-shake">Milk-shake</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Disponibilidade</label>
                        <select name="disponivel" class="form-select" required>
                            <option value="1">Disponível</option>
                            <option value="0">Esgotado</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Cadastrar produto
                    </button>

                </form>

            </div>
        </div>

    </main>

</body>
</html>
