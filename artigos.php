<?php
require_once 'assets/php/conexao.php';

$categoriaFiltro = trim($_GET['categoria'] ?? '');
$busca           = trim($_GET['q'] ?? '');

$sql    = "SELECT id, slug, titulo, resumo, categoria, autor, data_publicacao, capa, capa_alt FROM artigos WHERE status = 'publicado'";
$params = [];

if ($categoriaFiltro !== '') {
    $sql .= " AND categoria = :categoria";
    $params[':categoria'] = $categoriaFiltro;
}

if ($busca !== '') {
    $sql .= " AND (titulo LIKE :busca OR resumo LIKE :busca OR conteudo LIKE :busca)";
    $params[':busca'] = '%' . $busca . '%';
}

$sql .= " ORDER BY data_publicacao DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$artigos = $stmt->fetchAll() ?: [];

$categorias = $pdo->query("SELECT DISTINCT categoria FROM artigos WHERE status = 'publicado' ORDER BY categoria ASC")->fetchAll(PDO::FETCH_COLUMN) ?: [];

include 'assets/php/topo.php';
?>

<style>
  .artigos-filtros {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
  }

  .artigos-cats {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .cat-pill {
    padding: 8px 16px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 700;
    border: 1px solid #CBD5E1;
    background: #FFFFFF;
    color: #334155;
    transition: all 0.2s ease;
  }

  .cat-pill:hover, .cat-pill.active {
    background: #2578D9;
    color: #FFFFFF;
    border-color: #2578D9;
  }

  .artigos-busca-form {
    display: flex;
    gap: 8px;
  }

  .artigos-busca-form input {
    padding: 9px 14px;
    border: 2px solid #E2E8F0;
    border-radius: 999px;
    font-size: 0.9rem;
    min-width: 220px;
  }

  .artigos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
    gap: 24px;
  }

  .artigo-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 20px;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.05);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .artigo-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(15, 23, 42, 0.09);
  }

  .artigo-card-img {
    width: 100%;
    height: 195px;
    object-fit: cover;
  }

  .artigo-card-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex: 1;
  }

  .artigo-card-meta {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.78rem;
    font-weight: 700;
    color: #EB8C28;
    text-transform: uppercase;
    margin-bottom: 8px;
  }

  .artigo-card-title {
    font-size: 1.2rem;
    color: #0F172A;
    margin: 0 0 10px;
    line-height: 1.35;
  }

  .artigo-card-resumo {
    font-size: 0.92rem;
    color: #475569;
    line-height: 1.55;
    margin-bottom: 18px;
    flex: 1;
  }
</style>

<main class="admin-page">
  <div class="container">

    <div style="margin-bottom:32px;">
      <span class="sobre-eyebrow">Conteúdo &amp; Informação</span>
      <h1 class="sobre-title" style="font-size:2.2rem;">Artigos e Informativos APBEM</h1>
      <p class="sobre-text" style="max-width:680px;">
        Publicações sobre Esclerose Múltipla, direitos dos pacientes, qualidade de vida, tratamentos e ações institucionais na Paraíba.
      </p>
    </div>

    <!-- Filtros por Categoria e Busca -->
    <div class="artigos-filtros">
      <div class="artigos-cats">
        <a href="artigos.php" class="cat-pill <?= $categoriaFiltro === '' ? 'active' : '' ?>">Todos</a>
        <?php foreach ($categorias as $cat): ?>
          <a href="artigos.php?categoria=<?= urlencode($cat) ?>"
             class="cat-pill <?= $categoriaFiltro === $cat ? 'active' : '' ?>">
            <?= htmlspecialchars($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form method="GET" action="artigos.php" class="artigos-busca-form">
        <?php if ($categoriaFiltro !== ''): ?>
          <input type="hidden" name="categoria" value="<?= htmlspecialchars($categoriaFiltro) ?>">
        <?php endif; ?>
        <input type="text" name="q" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar artigo...">
        <button type="submit" class="pill-btn pill-azul" style="border:none; cursor:pointer; padding:9px 20px;">Buscar</button>
      </form>
    </div>

    <!-- Grid de Artigos -->
    <?php if (empty($artigos)): ?>
      <div class="admin-card" style="text-align:center; padding:40px; color:#64748B;">
        Nenhum artigo publicado encontrado para este filtro.
      </div>
    <?php else: ?>
      <div class="artigos-grid">
        <?php foreach ($artigos as $art): ?>
          <article class="artigo-card">
            <a href="artigo.php?id=<?= (int)$art['id'] ?>">
              <img src="<?= htmlspecialchars($art['capa']) ?>"
                   alt="<?= htmlspecialchars($art['capa_alt'] ?? $art['titulo']) ?>"
                   class="artigo-card-img">
            </a>

            <div class="artigo-card-body">
              <div class="artigo-card-meta">
                <span><?= htmlspecialchars($art['categoria']) ?></span>
                <span>&bull;</span>
                <span style="color:#64748B;"><?= date('d/m/Y', strtotime($art['data_publicacao'])) ?></span>
              </div>

              <h2 class="artigo-card-title">
                <a href="artigo.php?id=<?= (int)$art['id'] ?>" style="color:inherit;">
                  <?= htmlspecialchars($art['titulo']) ?>
                </a>
              </h2>

              <p class="artigo-card-resumo">
                <?= htmlspecialchars($art['resumo'] ?: 'Clique abaixo para ler o artigo completo.') ?>
              </p>

              <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #F1F5F9; padding-top:14px;">
                <small style="color:#64748B; font-weight:600;">Por <?= htmlspecialchars($art['autor']) ?></small>
                <a href="artigo.php?id=<?= (int)$art['id'] ?>" class="pill-btn pill-laranja" style="padding:8px 18px; font-size:0.84rem;">
                  Ler artigo
                </a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>