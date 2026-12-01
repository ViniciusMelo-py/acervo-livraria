<?php
require 'conexao.php';
$id = (int)($_GET['id'] ?? 0);

$st = $pdo->prepare("SELECT * FROM livros WHERE id = ?");
$st->execute([$id]);
$livro = $st->fetch(PDO::FETCH_ASSOC);
if (!$livro) { die('Livro não encontrado.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $st = $pdo->prepare(
      "UPDATE livros SET titulo=?, autor=?, genero=?, preco=?, quantidade=? WHERE id=?"
    );
    $st->execute([
      trim($_POST['titulo']), trim($_POST['autor']), trim($_POST['genero']),
      (float)$_POST['preco'], (int)$_POST['quantidade'], $id
    ]);
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Editar livro</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>Editar livro</h1></header>
<main>
  <form method="post">
    <label>Título <input name="titulo" required value="<?= htmlspecialchars($livro['titulo']) ?>"></label>
    <label>Autor <input name="autor" required value="<?= htmlspecialchars($livro['autor']) ?>"></label>
    <label>Gênero <input name="genero" value="<?= htmlspecialchars($livro['genero']) ?>"></label>
    <label>Preço (R$) <input name="preco" type="number" step="0.01" required value="<?= $livro['preco'] ?>"></label>
    <label>Quantidade <input name="quantidade" type="number" required value="<?= $livro['quantidade'] ?>"></label>
    <button class="btn" type="submit">Atualizar</button>
    <a href="index.php">Voltar</a>
  </form>
</main>
</body>
</html>