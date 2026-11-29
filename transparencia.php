<?php
require_once 'assets/php/conexao.php';

$cfg = $pdo->query("SELECT * FROM site_transparencia_config WHERE id = 1 LIMIT 1")->fetch() ?: [
    'eyebrow'           => 'Prestação de Contas & Governança',
    'titulo_pagina'     => 'Portal da Transparência APBEM',
    'subtitulo_pagina'  => 'Acesso público aos documentos institucionais, estatuto social, atas de assembleia, balancetes financeiros, relatórios de atividades e certidões da Associação Paraibana de Esclerose Múltipla.',
    'razao_social'      => 'Associação Paraibana de Esclerose Múltipla — APBEM',
    'cnpj'              => '',
    'endereco'          => 'João Pessoa — Paraíba',
    'diretoria_resumo'  => '',
    'texto_compromisso' => '',
];

$anoFiltro = (int)($_GET['ano'] ?? 0);
$catFiltro = trim($_GET['categoria'] ?? '');

$sql    = "SELECT * FROM transparencia_documentos WHERE status = 'publicado'";
$params = [];

if ($anoFiltro > 0) {
    $sql .= " AND ano_referencia = :ano";
    $params[':ano'] = $anoFiltro;
}

if ($catFiltro !== '') {
    $sql .= " AND categoria = :categoria";
    $params[':categoria'] = $catFiltro;
}

$sql .= " ORDER BY ano_referencia DESC, data_publicacao DESC, id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$documentos = $stmt->fetchAll() ?: [];

$anosDisponiveis = $pdo->query("SELECT DISTINCT ano_referencia FROM transparencia_documentos WHERE status = 'publicado' ORDER BY ano_referencia DESC")->fetchAll(PDO::FETCH_COLUMN) ?: [];
$catsDisponiveis = $pdo->query("SELECT DISTINCT categoria FROM transparencia_documentos WHERE status = 'publicado' ORDER BY categoria ASC")->fetchAll(PDO::FETCH_COLUMN) ?: [];

include 'assets/php/topo.php';
?>

<style>
  .transp-info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 18px;
    margin-bottom: 34px;
  }

  .transp-info-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-left: 4px solid #2578D9;
    border-radius: 16px;
    padding: 20px;
    box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
  }

  .transp-info-card h3 {
    font-size: 0.85rem;
    text-transform: uppercase;
    color: #2578D9;
    margin: 0 0 8px;
    letter-spacing: 0.03em;
  }

  .transp-info-card p {
    color: #1E293B;
    font-size: 0.95rem;
    line-height: 1.55;
    margin: 0;
  }

  .transp-filtros-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
    justify-content: space-between;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 14px 18px;
    margin-bottom: 24px;
  }

  .transp-pills {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
  }

  .t-pill {
    padding: 7px 14px;
    border-radius: 999px;
    font-size: 0.84rem;
    font-weight: 700;
    border: 1px solid #CBD5E1;
    background: #F8FAFC;
    color: #334155;
    transition: all 0.2s ease;
  }

  .t-pill:hover, .t-pill.active {
    background: #2578D9;
    color: #FFFFFF;
    border-color: #2578D9;
  }

  .transp-doc-card {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    flex-wrap: wrap;
    margin-bottom: 14px;
    box-shadow: 0 8px 22px rgba(15, 23, 42, 0.04);
  }

  .transp-doc-left {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    flex: 1;
    min-width: 260px;
  }

  .transp-ext-box {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    background: #FFF7ED;
    border: 1px solid #FED7AA;
    color: #EB8C28;
    font-weight: 800;
    font-size: 0.82rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }
</style>

<main class="admin-page">
  <div class="container">

    <div style="margin-bottom:32px;">
      <span class="sobre-eyebrow"><?= htmlspecialchars($cfg['eyebrow']) ?></span>
      <h1 class="sobre-title" style="font-size:2.2rem;"><?= htmlspecialchars($cfg['titulo_pagina']) ?></h1>
      <p class="sobre-text" style="max-width:740px;"><?= nl2br(htmlspecialchars($cfg['subtitulo_pagina'])) ?></p>
    </div>

    <!-- Cards Institucionais -->
    <section class="transp-info-grid">
      <div class="transp-info-card">
        <h3>Identificação Institucional</h3>
        <p><strong><?= htmlspecialchars($cfg['razao_social']) ?></strong></p>
        <?php if (!empty($cfg['cnpj'])): ?>
          <p style="margin-top:4px;">CNPJ: <strong><?= htmlspecialchars($cfg['cnpj']) ?></strong></p>
        <?php endif; ?>
        <?php if (!empty($cfg['endereco'])): ?>
          <p style="margin-top:4px; color:#475569;"><?= htmlspecialchars($cfg['endereco']) ?></p>
        <?php endif; ?>
      </div>

      <?php if (!empty($cfg['diretoria_resumo'])): ?>
        <div class="transp-info-card" style="border-left-color:#EB8C28;">
          <h3 style="color:#EB8C28;">Governança &amp; Diretoria</h3>
          <p><?= nl2br(htmlspecialchars($cfg['diretoria_resumo'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($cfg['texto_compromisso'])): ?>
        <div class="transp-info-card" style="border-left-color:#16A34A;">
          <h3 style="color:#16A34A;">Aplicação de Recursos</h3>
          <p><?= nl2br(htmlspecialchars($cfg['texto_compromisso'])) ?></p>
        </div>
      <?php endif; ?>
    </section>

    <!-- Barra de Filtros -->
    <div class="transp-filtros-bar">
      <div class="transp-pills">
        <a href="transparencia.php<?= $anoFiltro > 0 ? '?ano=' . $anoFiltro : '' ?>"
           class="t-pill <?= $catFiltro === '' ? 'active' : '' ?>">Todas as Categorias</a>
        <?php foreach ($catsDisponiveis as $cat): ?>
          <?php $qs = http_build_query(array_filter(['ano' => $anoFiltro ?: null, 'categoria' => $cat])); ?>
          <a href="transparencia.php?<?= $qs ?>"
             class="t-pill <?= $catFiltro === $cat ? 'active' : '' ?>">
            <?= htmlspecialchars($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($anosDisponiveis)): ?>
        <form method="GET" action="transparencia.php" style="display:flex; gap:8px; align-items:center;">
          <?php if ($catFiltro !== ''): ?>
            <input type="hidden" name="categoria" value="<?= htmlspecialchars($catFiltro) ?>">
          <?php endif; ?>
          <label for="filtroAno" style="font-size:0.85rem; font-weight:700; color:#475569;">Ano:</label>
          <select id="filtroAno" name="ano" onchange="this.form.submit()"
                  style="padding:7px 14px; border-radius:999px; border:1px solid #CBD5E1; font-weight:700; color:#0F172A;">
            <option value="0">Todos</option>
            <?php foreach ($anosDisponiveis as $anoOp): ?>
              <option value="<?= (int)$anoOp ?>" <?= $anoFiltro === (int)$anoOp ? 'selected' : '' ?>>
                <?= (int)$anoOp ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      <?php endif; ?>
    </div>

    <!-- Lista de Documentos -->
    <section>
      <?php if (empty($documentos)): ?>
        <div class="admin-card" style="text-align:center; padding:40px; color:#64748B;">
          Nenhum documento publicado para os filtros selecionados.
        </div>
      <?php else: ?>
        <?php foreach ($documentos as $doc): ?>
          <?php $ext = strtoupper(pathinfo($doc['arquivo'] ?? '', PATHINFO_EXTENSION) ?: 'PDF'); ?>
          <article class="transp-doc-card">
            <div class="transp-doc-left">
              <div class="transp-ext-box"><?= htmlspecialchars($ext) ?></div>
              <div>
                <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:center; margin-bottom:6px;">
                  <span style="background:#DBEAFE; color:#1D4ED8; font-size:0.75rem; font-weight:700; padding:3px 10px; border-radius:999px;">
                    <?= htmlspecialchars($doc['categoria']) ?>
                  </span>
                  <small style="color:#64748B; font-weight:700;">
                    Exercício <?= (int)$doc['ano_referencia'] ?> &bull; Publicado em <?= date('d/m/Y', strtotime($doc['data_publicacao'])) ?>
                    <?= !empty($doc['tamanho_kb']) ? ' &bull; ' . (int)$doc['tamanho_kb'] . ' KB' : '' ?>
                  </small>
                </div>

                <h2 style="font-size:1.15rem; color:#0F172A; margin:0 0 6px;">
                  <?= htmlspecialchars($doc['titulo']) ?>
                </h2>

                <?php if (!empty($doc['descricao'])): ?>
                  <p style="color:#475569; font-size:0.93rem; line-height:1.5; margin:0;">
                    <?= nl2br(htmlspecialchars($doc['descricao'])) ?>
                  </p>
                <?php endif; ?>
              </div>
            </div>

            <div style="display:flex; gap:10px; align-items:center;">
              <a href="<?= htmlspecialchars($doc['arquivo']) ?>" target="_blank" class="pill-btn pill-azul" style="padding:10px 20px; font-size:0.86rem;">
                Visualizar
              </a>
              <a href="<?= htmlspecialchars($doc['arquivo']) ?>" download class="pill-btn pill-laranja" style="padding:10px 20px; font-size:0.86rem;">
                Baixar
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>