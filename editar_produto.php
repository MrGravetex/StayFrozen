
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once 'conexao.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Produto inválido.");
}

$id = (int) $_GET['id'];

try {
    // Busca o produto pelo ID
    $sql = "SELECT * FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    $produto = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$produto) {
        die("Produto não encontrado.");
    }

    // Atualiza os dados quando o formulário é enviado
    if ($_SERVER["REQUEST_METHOD"] === "POST") {

        $nome = trim($_POST['nome']);
        $descricao = trim($_POST['descricao']);
        $preco = $_POST['preco'];
        $categoria = trim($_POST['categoria']);
        $disponivel = $_POST['disponivel'];

        if (
            $nome === "" ||
            $categoria === "" ||
            !is_numeric($preco) ||
            $preco < 0
        ) {
            $mensagem = "Preencha os campos corretamente.";
        } else {

            $sql = "UPDATE produtos SET
                    nome = :nome,
                    descricao = :descricao,
                    preco = :preco,
                    categoria = :categoria,
                    disponivel = :disponivel
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':nome' => $nome,
                ':descricao' => $descricao,
                ':preco' => $preco,
                ':categoria' => $categoria,
                ':disponivel' => $disponivel,
                ':id' => $id
            ]);

            header("Location: produtos.php");
            exit;
        }
    }

} catch (PDOException $erro) {
    die("Erro ao editar produto: " . $erro->getMessage());
}

function valor($campo) {
    return htmlspecialchars($campo ?? '', ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar produto - Stay Frozen</title>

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

        <h1 class="text-center mb-4">Editar produto 🍨</h1>

        <?php if (isset($mensagem)): ?>
            <div class="alert alert-warning">
                <?= valor($mensagem) ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <div class="col-md-7">

                <form method="POST" class="card card-body shadow-sm">

                    <div class="mb-3">
                        <label class="form-label">Nome do produto</label>
                        <input type="text" name="nome"
                               class="form-control" maxlength="100"
                               value="<?= valor($produto['nome']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descrição</label>
                        <textarea name="descricao" class="form-control"
                                  rows="3"><?= valor($produto['descricao']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preço (R$)</label>
                        <input type="number" name="preco"
                               class="form-control" min="0" step="0.01"
                               value="<?= valor($produto['preco']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Categoria</label>
                        <select name="categoria" class="form-select" required>
                            <option value="Sorvete" <?= $produto['categoria'] === 'Sorvete' ? 'selected' : '' ?>>Sorvete</option>
                            <option value="Açaí" <?= $produto['categoria'] === 'Açaí' ? 'selected' : '' ?>>Açaí</option>
                            <option value="Milk-shake" <?= $produto['categoria'] === 'Milk-shake' ? 'selected' : '' ?>>Milk-shake</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Disponibilidade</label>
                        <select name="disponivel" class="form-select">
                            <option value="1" <?= (int)$produto['disponivel'] === 1 ? 'selected' : '' ?>>Disponível</option>
                            <option value="0" <?= (int)$produto['disponivel'] === 0 ? 'selected' : '' ?>>Esgotado</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Salvar alterações
                    </button>

                </form>

            </div>
        </div>

    </main>

</body>
</html>
