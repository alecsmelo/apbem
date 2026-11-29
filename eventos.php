<?php
require_once 'assets/php/conexao.php';

$cfg = $pdo->query("SELECT * FROM site_eventos_config WHERE id = 1 LIMIT 1")->fetch() ?: [
    'eyebrow'               => 'Agenda & Ações Sociais',
    'titulo_pagina'         => 'Eventos e Campanhas APBEM',
    'subtitulo_pagina'      => 'Acompanhe nossas ações de conscientização, encontros de acolhimento, a Caravana E.M. e os registros fotográficos das atividades realizadas na Paraíba.',
    'mostrar_proximos'      => 1,
    'mostrar_realizados'    => 1,
    'mostrar_galeria_geral' => 1,
];

$hoje = date('Y-m-d');
$eventosPublicados = $pdo->query("SELECT * FROM eventos WHERE status = 'publicado' ORDER BY data_evento DESC, id DESC")->fetchAll() ?: [];

$proximos   = array_values(array_filter($eventosPublicados, fn($e) => $e['data_evento'] >= $hoje));
$realizados = array_values(array_filter($eventosPublicados, fn($e) => $e['data_evento'] < $hoje));

// Ordena próximos eventos do mais próximo para o mais distante
usort($proximos, fn($a, $b) => strcmp($a['data_evento'], $b['data_evento']));

$fotosPorEvento = [];
$todasFotos = $pdo->query("SELECT * FROM evento_fotos ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];
foreach ($todasFotos as $f) {
    $fotosPorEvento[(int)$f['evento_id']][] = $f;
}

include 'assets/php/topo.php';
?>

<style>
  .evento-card-publico {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 10px 26px rgba(15, 23, 42, 0.05);
    margin-bottom: 28px;
  }

  .evento-card-topo {
    display: grid;
    grid-template-columns: 320px 1fr;
    gap: 24px;
    padding: 24px;
    align-items: center;
  }

  .evento-card-topo img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    border-radius: 16px;
  }

  .evento-galeria-box {
    background: #F8FAFC;
    border-top: 1px solid #E2E8F0;
    padding: 18px 24px 24px;
  }

  .evento-galeria-thumbs {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(140px, 1fr));
    gap: 12px;
    margin-top: 12px;
  }

  .evento-galeria-thumbs img {
    width: 100%;
    height: 105px;
    object-fit: cover;
    border-radius: 12px;
    cursor: pointer;
    border: 2px solid transparent;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }

  .evento-galeria-thumbs img:hover {
    transform: scale(1.03);
    border-color: #EB8C28;
  }

  @media (max-width: 768px) {
    .evento-card-topo { grid-template-columns: 1fr; }
  }
</style>

<main class="admin-page">
  <div class="container">

    <div style="margin-bottom:36px;">
      <span class="sobre-eyebrow"><?= htmlspecialchars($cfg['eyebrow']) ?></span>
      <h1 class="sobre-title" style="font-size:2.2rem;"><?= htmlspecialchars($cfg['titulo_pagina']) ?></h1>
      <p class="sobre-text" style="max-width:680px;"><?= nl2br(htmlspecialchars($cfg['subtitulo_pagina'])) ?></p>
    </div>

    <!-- PRÓXIMOS EVENTOS -->
    <?php if (!empty($cfg['mostrar_proximos'])): ?>
      <section style="margin-bottom:44px;">
        <h2 style="font-size:1.45rem; color:#2578D9; margin-bottom:18px;">Próximos Eventos</h2>
        <?php if (empty($proximos)): ?>
          <div class="admin-card" style="padding:24px; color:#64748B;">
            Nenhum evento futuro agendado no momento.
          </div>
        <?php else: ?>
          <?php foreach ($proximos as $ev): ?>
            <?php $evId = (int)$ev['id']; $fotos = $fotosPorEvento[$evId] ?? []; ?>
            <article class="evento-card-publico" id="evento-<?= $evId ?>">
              <div class="evento-card-topo">
                <img src="<?= htmlspecialchars($ev['banner']) ?>" alt="<?= htmlspecialchars($ev['banner_alt'] ?? $ev['titulo']) ?>">
                <div>
                  <span style="display:inline-block; background:#DBEAFE; color:#1D4ED8; font-weight:700; font-size:0.8rem; padding:4px 12px; border-radius:999px; margin-bottom:8px;">
                    <?= date('d/m/Y', strtotime($ev['data_evento'])) ?><?= !empty($ev['horario']) ? ' &bull; ' . htmlspecialchars($ev['horario']) : '' ?>
                  </span>
                  <h3 style="font-size:1.4rem; color:#0F172A; margin:0 0 8px;"><?= htmlspecialchars($ev['titulo']) ?></h3>
                  <p style="font-size:0.9rem; font-weight:700; color:#EB8C28; margin-bottom:10px;">
                    Realização: <?= htmlspecialchars($ev['realizacao']) ?><?= !empty($ev['local_evento']) ? ' | Local: ' . htmlspecialchars($ev['local_evento']) : '' ?>
                  </p>
                  <p style="color:#334155; line-height:1.6;"><?= nl2br(htmlspecialchars($ev['descricao'] ?? '')) ?></p>
                </div>
              </div>

              <?php if (!empty($cfg['mostrar_galeria_geral']) && !empty($ev['exibir_galeria']) && !empty($fotos)): ?>
                <div class="evento-galeria-box">
                  <strong style="font-size:0.9rem; color:#1E293B;">Galeria de Fotos (<?= count($fotos) ?>)</strong>
                  <div class="evento-galeria-thumbs">
                    <?php foreach ($fotos as $f): ?>
                      <img src="<?= htmlspecialchars($f['arquivo']) ?>"
                           alt="<?= htmlspecialchars($f['legenda'] ?? $ev['titulo']) ?>"
                           title="<?= htmlspecialchars($f['legenda'] ?? '') ?>"
                           onclick="abrirFotoLightbox('<?= htmlspecialchars($f['arquivo'], ENT_QUOTES) ?>', '<?= htmlspecialchars($f['legenda'] ?? '', ENT_QUOTES) ?>')">
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>

    <!-- EVENTOS REALIZADOS -->
    <?php if (!empty($cfg['mostrar_realizados'])): ?>
      <section>
        <h2 style="font-size:1.45rem; color:#1E293B; margin-bottom:18px;">Eventos Realizados</h2>
        <?php if (empty($realizados)): ?>
          <div class="admin-card" style="padding:24px; color:#64748B;">
            Nenhum evento anterior registrado ainda.
          </div>
        <?php else: ?>
          <?php foreach ($realizados as $ev): ?>
            <?php $evId = (int)$ev['id']; $fotos = $fotosPorEvento[$evId] ?? []; ?>
            <article class="evento-card-publico" id="evento-<?= $evId ?>">
              <div class="evento-card-topo">
                <img src="<?= htmlspecialchars($ev['banner']) ?>" alt="<?= htmlspecialchars($ev['banner_alt'] ?? $ev['titulo']) ?>">
                <div>
                  <span style="display:inline-block; background:#F1F5F9; color:#475569; font-weight:700; font-size:0.8rem; padding:4px 12px; border-radius:999px; margin-bottom:8px;">
                    Realizado em <?= date('d/m/Y', strtotime($ev['data_evento'])) ?>
                  </span>
                  <h3 style="font-size:1.35rem; color:#0F172A; margin:0 0 8px;"><?= htmlspecialchars($ev['titulo']) ?></h3>
                  <p style="font-size:0.9rem; font-weight:700; color:#EB8C28; margin-bottom:10px;">
                    Realização: <?= htmlspecialchars($ev['realizacao']) ?><?= !empty($ev['local_evento']) ? ' | Local: ' . htmlspecialchars($ev['local_evento']) : '' ?>
                  </p>
                  <p style="color:#334155; line-height:1.6;"><?= nl2br(htmlspecialchars($ev['descricao'] ?? '')) ?></p>
                </div>
              </div>

              <?php if (!empty($cfg['mostrar_galeria_geral']) && !empty($ev['exibir_galeria']) && !empty($fotos)): ?>
                <div class="evento-galeria-box">
                  <strong style="font-size:0.9rem; color:#1E293B;">Galeria de Fotos do Evento (<?= count($fotos) ?>)</strong>
                  <div class="evento-galeria-thumbs">
                    <?php foreach ($fotos as $f): ?>
                      <img src="<?= htmlspecialchars($f['arquivo']) ?>"
                           alt="<?= htmlspecialchars($f['legenda'] ?? $ev['titulo']) ?>"
                           title="<?= htmlspecialchars($f['legenda'] ?? '') ?>"
                           onclick="abrirFotoLightbox('<?= htmlspecialchars($f['arquivo'], ENT_QUOTES) ?>', '<?= htmlspecialchars($f['legenda'] ?? '', ENT_QUOTES) ?>')">
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </section>
    <?php endif; ?>

  </div>
</main>

<!-- Modal Lightbox para ampliar fotos da galeria -->
<div id="lightboxEvento" onclick="if(event.target===this) fecharFotoLightbox()"
     style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.88); z-index:1200; align-items:center; justify-content:center; padding:24px;">
  <div style="max-width:860px; width:100%; text-align:center; position:relative;">
    <button type="button" onclick="fecharFotoLightbox()"
            style="position:absolute; top:-36px; right:0; background:none; border:none; color:#fff; font-size:2rem; cursor:pointer;">&times;</button>
    <img id="lightboxImg" src="" alt="" style="max-height:78vh; margin:0 auto; border-radius:16px; box-shadow:0 12px 32px rgba(0,0,0,0.4);">
    <p id="lightboxLegenda" style="color:#F8FAFC; font-size:0.95rem; margin-top:12px;"></p>
  </div>
</div>

<script>
function abrirFotoLightbox(src, legenda) {
  document.getElementById('lightboxImg').src = src;
  document.getElementById('lightboxLegenda').textContent = legenda || '';
  document.getElementById('lightboxEvento').style.display = 'flex';
}
function fecharFotoLightbox() {
  document.getElementById('lightboxEvento').style.display = 'none';
}
</script>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>