<?php
require 'conexao.php';
header('Content-Type: application/json; charset=utf-8');

$q      = trim($_GET['q'] ?? '');
$pagina = max(1, (int)($_GET['pagina'] ?? 1));
$por    = 5;
$offset = ($pagina - 1) * $por;
$like   = "%$q%";

$st = $pdo->prepare("SELECT COUNT(*) FROM livros WHERE titulo LIKE :q");
$st->execute([':q' => $like]);
$total = (int)$st->fetchColumn();

$st = $pdo->prepare(
  "SELECT * FROM livros WHERE titulo LIKE :q ORDER BY id DESC LIMIT :lim OFFSET :off"
);
$st->bindValue(':q', $like);
$st->bindValue(':lim', $por, PDO::PARAM_INT);
$st->bindValue(':off', $offset, PDO::PARAM_INT);
$st->execute();

echo json_encode([
  'livros'  => $st->fetchAll(PDO::FETCH_ASSOC),
  'paginas' => max(1, (int)ceil($total / $por)),
  'pagina'  => $pagina
]);