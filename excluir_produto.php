
<?php
require_once 'conexao.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: produtos.php");
    exit;
}

if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    die("Produto inválido.");
}

$id = (int) $_POST['id'];

try {
    $sql = "DELETE FROM produtos WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':id' => $id]);

    header("Location: produtos.php");
    exit;

} catch (PDOException $erro) {
    die("Erro ao excluir produto: " . $erro->getMessage());
}
?>
