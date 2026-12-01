let pagina = 1;

function esc(texto) {
  const d = document.createElement('div');
  d.textContent = texto ?? '';
  return d.innerHTML;
}

async function carregar() {
  const q = document.getElementById('busca').value;
  const resp = await fetch(`api.php?q=${encodeURIComponent(q)}&pagina=${pagina}`);
  const dados = await resp.json();

  const lista = document.getElementById('lista');
  lista.innerHTML = dados.livros.length
    ? dados.livros.map(l => `
        <tr>
          <td>${esc(l.titulo)}</td>
          <td>${esc(l.autor)}</td>
          <td>${esc(l.genero)}</td>
          <td>R$ ${Number(l.preco).toFixed(2).replace('.', ',')}</td>
          <td>${l.quantidade}</td>
          <td><a href="editar.php?id=${l.id}">Editar</a></td>
        </tr>`).join('')
    : '<tr><td colspan="6">Nenhum livro encontrado.</td></tr>';

  const pag = document.getElementById('paginacao');
  pag.innerHTML = '';
  for (let i = 1; i <= dados.paginas; i++) {
    const b = document.createElement('button');
    b.textContent = i;
    if (i === dados.pagina) b.className = 'ativo';
    b.onclick = () => { pagina = i; carregar(); };
    pag.appendChild(b);
  }
}

document.getElementById('busca').addEventListener('input', () => {
  pagina = 1;
  carregar();
});

carregar();