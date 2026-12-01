<?php
require 'conexao.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $autor  = trim($_POST['autor'] ?? '');
    $genero = trim($_POST['genero'] ?? '');
    $preco  = (float)str_replace(',', '.', $_POST['preco'] ?? '0');
    $qtd    = (int)($_POST['quantidade'] ?? 0);

    if ($titulo === '' || $autor === '') {
        $msg = 'Preencha título e autor.';
    } else {
        $st = $pdo->prepare(
          "INSERT INTO livros (titulo, autor, genero, preco, quantidade) VALUES (?,?,?,?,?)"
        );
        $st->execute([$titulo, $autor, $genero, $preco, $qtd]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Cadastrar livro</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Cadastrar livro</h1></header>
<main>
  <?php if ($msg): ?><p class="erro"><?= htmlspecialchars($msg) ?></p><?php endif; ?>
  <form method="post">
    <label>Título <input name="titulo" required></label>
    <label>Autor <input name="autor" required></label>
    <label>Gênero <input name="genero"></label>
    <label>Preço (R$) <input name="preco" type="number" step="0.01" min="0" required></label>
    <label>Quantidade <input name="quantidade" type="number" min="0" required></label>
    <button class="btn" type="submit">Salvar</button>
    <a href="index.php">Voltar</a>
  </form>
</main>
</body>
</html>