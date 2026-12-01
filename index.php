<?php
require 'conexao.php';
$stats = $pdo->query(
  "SELECT COUNT(*) AS total, COALESCE(SUM(preco*quantidade),0) AS valor FROM livros"
)->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Acervo da Livraria</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header><h1>📚 Acervo da Livraria</h1></header>
<main>
  <section class="dashboard">
    <div class="card"><span>Livros cadastrados</span>
      <strong><?= (int)$stats['total'] ?></strong></div>
    <div class="card"><span>Valor total do acervo</span>
      <strong>R$ <?= number_format($stats['valor'], 2, ',', '.') ?></strong></div>
  </section>

  <div class="barra">
    <input type="text" id="busca" placeholder="Pesquisar por título...">
    <a class="btn" href="cadastrar.php">+ Novo livro</a>
  </div>

  <div class="tabela-wrap">
    <table>
      <thead>
        <tr><th>Título</th><th>Autor</th><th>Gênero</th><th>Preço</th><th>Qtd</th><th>Ação</th></tr>
      </thead>
      <tbody id="lista"></tbody>
    </table>
  </div>
  <div id="paginacao"></div>
</main>
<script src="script.js"></script>
</body>
</html>