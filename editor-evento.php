<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'assets/php/conexao.php';

// Configurações da página pública de eventos
$configPagina = $pdo->query("SELECT * FROM site_eventos_config WHERE id = 1 LIMIT 1")->fetch() ?: [
    'eyebrow'               => 'Agenda & Ações Sociais',
    'titulo_pagina'         => 'Eventos e Campanhas APBEM',
    'subtitulo_pagina'      => 'Acompanhe nossas ações de conscientização, encontros de acolhimento, a Caravana E.M. e os registros fotográficos das atividades realizadas na Paraíba.',
    'mostrar_proximos'      => 1,
    'mostrar_realizados'    => 1,
    'mostrar_galeria_geral' => 1,
];

// Lista de eventos e suas fotos
$eventos = $pdo->query("SELECT * FROM eventos ORDER BY data_evento DESC, id DESC")->fetchAll() ?: [];
$fotosPorEvento = [];
$todasFotos = $pdo->query("SELECT * FROM evento_fotos ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];
foreach ($todasFotos as $f) {
    $fotosPorEvento[(int)$f['evento_id']][] = $f;
}

include 'assets/php/topo.php';
?>

<style>
  .galeria-admin-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(175px, 1fr));
    gap: 14px;
    margin-top: 14px;
  }

  .galeria-foto-card {
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-radius: 14px;
    padding: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .galeria-foto-card img {
    width: 100%;
    height: 110px;
    object-fit: cover;
    border-radius: 10px;
  }

  .galeria-foto-card input {
    padding: 6px 8px !important;
    font-size: 0.8rem !important;
    border-radius: 8px !important;
  }

  .btn-remover-foto {
    background: #FEE2E2;
    color: #DC2626;
    border: none;
    border-radius: 8px;
    padding: 6px;
    font-size: 0.78rem;
    font-weight: 700;
    cursor: pointer;
  }

  .btn-remover-foto:hover {
    background: #FECACA;
  }

  .check-inline-box {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    padding: 11px 14px;
    border-radius: 12px;
    cursor: pointer;
    font-weight: 600;
    font-size: 0.9rem;
    color: #1E293B;
  }

  .check-inline-box input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #2578D9;
    cursor: pointer;
  }

  .evento-item-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 16px;
    padding: 16px;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    background: #F8FAFC;
    flex-wrap: wrap;
    margin-bottom: 12px;
  }

  .badge-status {
    display: inline-block;
    font-size: 0.72rem;
    font-weight: 700;
    text-transform: uppercase;
    padding: 2px 10px;
    border-radius: 999px;
  }
  .badge-publicado { background: #DCFCE7; color: #15803D; }
  .badge-rascunho { background: #FEF3C7; color: #B45309; }
  .badge-destaque { background: #DBEAFE; color: #1D4ED8; }

  .btn-acao-mini {
    border: none;
    border-radius: 999px;
    padding: 8px 14px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
  }
</style>

<main class="admin-page">
  <div class="container">

    <div class="admin-header-bar">
      <div>
        <span class="hero-eyebrow">Área Administrativa</span>
        <h1 class="admin-page-title">Editor e Administrador de Eventos</h1>
        <p class="admin-subtitle">
          Gerencie o que é exibido na página de eventos, cadastre ações e monte galerias de fotos para cada evento.
        </p>
      </div>

      <div style="display:flex; gap:10px; align-items:center; flex-shrink:0;">
        <a href="painel.php" class="btn-admin-novo" style="text-decoration:none;">&larr; Voltar ao Painel</a>
        <a href="eventos.php" target="_blank" class="pill-btn pill-azul">Ver Página de Eventos</a>
      </div>
    </div>

    <!-- =========================================================
         BLOCO 1: ADMINISTRADOR DA PÁGINA PÚBLICA DE EVENTOS
         ========================================================= -->
    <section class="admin-card">
      <h2 style="font-size:1.2rem; color:#0F172A; margin-bottom:16px; border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
        1. O que aparece na Página de Eventos (eventos.php)
      </h2>

      <form id="formConfigEventos">
        <div class="admin-row">
          <div class="admin-field">
            <label for="cfg_eyebrow">Etiqueta Superior</label>
            <input type="text" id="cfg_eyebrow" name="eyebrow" value="<?= htmlspecialchars($configPagina['eyebrow']) ?>">
          </div>

          <div class="admin-field" style="grid-column: span 2;">
            <label for="cfg_titulo">Título Principal da Página de Eventos</label>
            <input type="text" id="cfg_titulo" name="titulo_pagina" value="<?= htmlspecialchars($configPagina['titulo_pagina']) ?>" required>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="cfg_subtitulo">Texto Introdutório da Página</label>
            <textarea id="cfg_subtitulo" name="subtitulo_pagina" rows="2"><?= htmlspecialchars($configPagina['subtitulo_pagina']) ?></textarea>
          </div>
        </div>

        <div class="admin-row">
          <label class="check-inline-box">
            <input type="checkbox" name="mostrar_proximos" value="1" <?= !empty($configPagina['mostrar_proximos']) ? 'checked' : '' ?>>
            Exibir seção "Próximos Eventos"
          </label>

          <label class="check-inline-box">
            <input type="checkbox" name="mostrar_realizados" value="1" <?= !empty($configPagina['mostrar_realizados']) ? 'checked' : '' ?>>
            Exibir seção "Eventos Realizados"
          </label>

          <label class="check-inline-box">
            <input type="checkbox" name="mostrar_galeria_geral" value="1" <?= !empty($configPagina['mostrar_galeria_geral']) ? 'checked' : '' ?>>
            Exibir "Galeria de Fotos dos Eventos"
          </label>
        </div>

        <div class="admin-actions">
          <button type="submit" id="btnSalvarConfigEv" class="pill-btn pill-azul" style="border:none; cursor:pointer;">
            Salvar Exibição da Página
          </button>
        </div>
        <p id="statusConfigEv" style="display:none; margin:12px 0 0; font-weight:700; font-size:0.9rem;"></p>
      </form>
    </section>

    <!-- =========================================================
         BLOCO 2: CRIAR / EDITAR EVENTO + GALERIA DE FOTOS
         ========================================================= -->
    <section class="admin-card">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">
        <h2 id="tituloFormEvento" style="font-size:1.2rem; color:#0F172A; margin:0;">
          2. Cadastrar Novo Evento &amp; Galeria
        </h2>
        <button type="button" class="btn-admin-novo" style="padding:8px 16px; font-size:0.85rem;" onclick="limparFormEvento()">
          + Limpar / Novo Evento
        </button>
      </div>

      <form id="formEditorEvento" enctype="multipart/form-data">
        <input type="hidden" id="ev_id" name="id" value="">

        <div class="admin-row">
          <div class="admin-field" style="grid-column: span 2;">
            <label for="ev_titulo">Título do Evento *</label>
            <input type="text" id="ev_titulo" name="titulo" placeholder="Ex: Caravana E.M. — João Pessoa" required>
          </div>

          <div class="admin-field">
            <label for="ev_realizacao">Realização / Parceiro</label>
            <input type="text" id="ev_realizacao" name="realizacao" value="APBEM">
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="ev_data">Data do Evento *</label>
            <input type="date" id="ev_data" name="data_evento" value="<?= date('Y-m-d') ?>" required>
          </div>

          <div class="admin-field">
            <label for="ev_horario">Horário</label>
            <input type="text" id="ev_horario" name="horario" placeholder="Ex: 08h às 12h">
          </div>

          <div class="admin-field">
            <label for="ev_local">Local do Evento</label>
            <input type="text" id="ev_local" name="local_evento" placeholder="Ex: Auditório do CREM-PB, João Pessoa">
          </div>

          <div class="admin-field">
            <label for="ev_status">Visibilidade no Site</label>
            <select id="ev_status" name="status">
              <option value="publicado" selected>Publicado (Aparece no site)</option>
              <option value="rascunho">Oculto / Rascunho</option>
            </select>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="ev_descricao">Descrição Completa do Evento</label>
            <textarea id="ev_descricao" name="descricao" rows="3" placeholder="Detalhes da programação, público-alvo e objetivos..."></textarea>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="ev_banner_upload">Banner Principal do Evento (JPG, PNG ou WebP)</label>
            <input type="file" id="ev_banner_upload" name="banner_upload" accept="image/jpeg,image/png,image/webp" onchange="previewBannerEv(this)">
            <input type="hidden" id="ev_banner_atual" name="banner_atual" value="assets/img/caravana-em.png">
            <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
              <img id="prev_ev_banner" src="assets/img/caravana-em.png" alt="Prévia Banner" style="height:56px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
              <small id="txt_ev_banner" style="color:#64748B;">assets/img/caravana-em.png</small>
            </div>
          </div>

          <div class="admin-field">
            <label for="ev_banner_alt">Descrição do Banner (Acessibilidade)</label>
            <input type="text" id="ev_banner_alt" name="banner_alt">
          </div>
        </div>

        <div class="admin-row">
          <label class="check-inline-box">
            <input type="checkbox" id="ev_destaque_capa" name="destaque_capa" value="1">
            Destacar este evento no Card Azul da Página Inicial (Home)
          </label>

          <label class="check-inline-box">
            <input type="checkbox" id="ev_exibir_galeria" name="exibir_galeria" value="1" checked>
            Exibir galeria de fotos deste evento na página pública
          </label>
        </div>

        <!-- GALERIA DE FOTOS DO EVENTO -->
        <div style="background:#F8FAFC; border:1px solid #CBD5E1; border-radius:16px; padding:18px; margin-bottom:20px;">
          <h3 style="font-size:1rem; color:#2578D9; margin:0 0 10px;">Galeria de Fotos do Evento</h3>
          <div class="admin-row" style="margin-bottom:8px;">
            <div class="admin-field">
              <label for="galeria_upload">Adicionar Fotos à Galeria (selecione várias imagens de uma vez)</label>
              <input type="file" id="galeria_upload" name="galeria_upload[]" accept="image/jpeg,image/png,image/webp" multiple onchange="previewNovasFotosGaleria(this)">
            </div>

            <div class="admin-field">
              <label for="nova_legenda_padrao">Legenda Padrão para as Novas Fotos</label>
              <input type="text" id="nova_legenda_padrao" name="nova_legenda_padrao" placeholder="Ex: Registro da Caravana E.M.">
            </div>
          </div>

          <!-- Prévia das fotos recém-selecionadas -->
          <div id="previewNovasFotosContainer" class="galeria-admin-grid"></div>

          <!-- Fotos já salvas no banco (aparecem ao editar um evento) -->
          <div id="galeriaExistenteWrapper" style="display:none; margin-top:16px; border-top:1px solid #E2E8F0; padding-top:14px;">
            <strong style="font-size:0.88rem; color:#334155;">Fotos já salvas neste evento (edite a legenda ou remova):</strong>
            <div id="galeriaExistenteGrid" class="galeria-admin-grid"></div>
          </div>
        </div>

        <div class="admin-actions">
          <button type="submit" id="btnSalvarEvento" class="btn-admin-salvar">
            Salvar Evento e Fotos
          </button>
          <button type="button" class="btn-admin-novo" onclick="limparFormEvento()">
            Cancelar
          </button>
        </div>

        <p id="statusEditorEvento" style="display:none; margin:14px 0 0; font-weight:700; font-size:0.95rem;"></p>
      </form>
    </section>

    <!-- =========================================================
         BLOCO 3: LISTA DE EVENTOS CADASTRADOS (CONTROLE RÁPIDO)
         ========================================================= -->
    <section class="admin-card">
      <h2 style="font-size:1.2rem; color:#0F172A; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
        3. Eventos Cadastrados (<?= count($eventos) ?>)
      </h2>

      <?php if (empty($eventos)): ?>
        <p style="text-align:center; color:#64748B; padding:24px; border:1px dashed #CBD5E1; border-radius:12px;">
          Nenhum evento cadastrado ainda.
        </p>
      <?php else: ?>
        <?php foreach ($eventos as $ev): ?>
          <?php
            $evId = (int)$ev['id'];
            $fotosEv = $fotosPorEvento[$evId] ?? [];
            $isPub = ($ev['status'] ?? '') === 'publicado';
          ?>
          <article class="evento-item-row" id="ev-row-<?= $evId ?>">
            <div style="display:flex; align-items:center; gap:14px; flex:1; min-width:250px;">
              <img src="<?= htmlspecialchars($ev['banner']) ?>" alt="" style="width:84px; height:60px; border-radius:10px; object-fit:cover; border:1px solid #CBD5E1;">
              <div>
                <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; margin-bottom:4px;">
                  <span class="badge-status <?= $isPub ? 'badge-publicado' : 'badge-rascunho' ?>">
                    <?= $isPub ? 'Visível no Site' : 'Oculto' ?>
                  </span>
                  <?php if (!empty($ev['destaque_capa'])): ?>
                    <span class="badge-status badge-destaque">Destaque na Home</span>
                  <?php endif; ?>
                  <small style="color:#64748B; font-weight:600;">
                    <?= date('d/m/Y', strtotime($ev['data_evento'])) ?> &bull; <?= count($fotosEv) ?> foto(s) na galeria
                  </small>
                </div>
                <h3 style="font-size:1rem; color:#0F172A; margin:0 0 2px;"><?= htmlspecialchars($ev['titulo']) ?></h3>
                <small style="color:#475569;"><?= htmlspecialchars($ev['realizacao']) ?><?= !empty($ev['local_evento']) ? ' — ' . htmlspecialchars($ev['local_evento']) : '' ?></small>
              </div>
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <button type="button" class="btn-acao-mini" style="background:#F1F5F9; color:#0F172A; border:1px solid #CBD5E1;"
                      onclick="alternarVisibilidadeEvento(<?= $evId ?>, '<?= $isPub ? 'rascunho' : 'publicado' ?>')">
                <?= $isPub ? 'Ocultar do Site' : 'Publicar no Site' ?>
              </button>

              <button type="button" class="btn-acao-mini" style="background:#DBEAFE; color:#1D4ED8;"
                      onclick='carregarEventoParaEdicao(<?= json_encode($ev, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, <?= json_encode($fotosEv, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                Editar / Galeria
              </button>

              <button type="button" class="btn-acao-mini" style="background:#FEE2E2; color:#DC2626;"
                      onclick="excluirEvento(<?= $evId ?>, '<?= htmlspecialchars($ev['titulo'], ENT_QUOTES) ?>')">
                Excluir
              </button>
            </div>
          </article>
        <?php endforeach; ?>
      <?php endif; ?>
    </section>

  </div>
</main>

<script>
function previewBannerEv(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => document.getElementById('prev_ev_banner').src = e.target.result;
    reader.readAsDataURL(input.files[0]);
  }
}

function previewNovasFotosGaleria(input) {
  const container = document.getElementById('previewNovasFotosContainer');
  container.innerHTML = '';
  if (!input.files) return;

  Array.from(input.files).forEach(file => {
    const reader = new FileReader();
    reader.onload = e => {
      const card = document.createElement('div');
      card.className = 'galeria-foto-card';
      card.innerHTML = `
        <img src="${e.target.result}" alt="">
        <small style="color:#16A34A; font-weight:700; text-align:center;">Nova foto pronta para envio</small>
      `;
      container.appendChild(card);
    };
    reader.readAsDataURL(file);
  });
}

function carregarEventoParaEdicao(ev, fotos) {
  document.getElementById('tituloFormEvento').textContent = 'Editando Evento #' + ev.id;
  document.getElementById('ev_id').value = ev.id || '';
  document.getElementById('ev_titulo').value = ev.titulo || '';
  document.getElementById('ev_realizacao').value = ev.realizacao || 'APBEM';
  document.getElementById('ev_data').value = ev.data_evento || '';
  document.getElementById('ev_horario').value = ev.horario || '';
  document.getElementById('ev_local').value = ev.local_evento || '';
  document.getElementById('ev_status').value = ev.status || 'publicado';
  document.getElementById('ev_descricao').value = ev.descricao || '';
  document.getElementById('ev_banner_atual').value = ev.banner || 'assets/img/caravana-em.png';
  document.getElementById('ev_banner_alt').value = ev.banner_alt || '';
  document.getElementById('prev_ev_banner').src = ev.banner || 'assets/img/caravana-em.png';
  document.getElementById('txt_ev_banner').textContent = ev.banner || 'assets/img/caravana-em.png';
  document.getElementById('ev_destaque_capa').checked = Number(ev.destaque_capa) === 1;
  document.getElementById('ev_exibir_galeria').checked = Number(ev.exibir_galeria) === 1;
  document.getElementById('previewNovasFotosContainer').innerHTML = '';

  const wrapper = document.getElementById('galeriaExistenteWrapper');
  const grid = document.getElementById('galeriaExistenteGrid');
  grid.innerHTML = '';

  if (Array.isArray(fotos) && fotos.length > 0) {
    wrapper.style.display = 'block';
    fotos.forEach(f => {
      const card = document.createElement('div');
      card.className = 'galeria-foto-card';
      card.id = 'foto-card-' + f.id;
      const legendaSafe = String(f.legenda || '').replace(/"/g, '&quot;');
      card.innerHTML = `
        <img src="${f.arquivo}" alt="">
        <input type="text" name="legenda_existente[${f.id}]" value="${legendaSafe}" placeholder="Legenda da foto">
        <button type="button" class="btn-remover-foto" onclick="removerFotoExistente(${f.id})">Remover Foto</button>
      `;
      grid.appendChild(card);
    });
  } else {
    wrapper.style.display = 'none';
  }

  document.getElementById('btnSalvarEvento').textContent = 'Atualizar Evento e Fotos';
  document.getElementById('formEditorEvento').scrollIntoView({ behavior: 'smooth' });
}

function limparFormEvento() {
  document.getElementById('formEditorEvento').reset();
  document.getElementById('tituloFormEvento').textContent = '2. Cadastrar Novo Evento & Galeria';
  document.getElementById('ev_id').value = '';
  document.getElementById('ev_banner_atual').value = 'assets/img/caravana-em.png';
  document.getElementById('prev_ev_banner').src = 'assets/img/caravana-em.png';
  document.getElementById('txt_ev_banner').textContent = 'assets/img/caravana-em.png';
  document.getElementById('previewNovasFotosContainer').innerHTML = '';
  document.getElementById('galeriaExistenteGrid').innerHTML = '';
  document.getElementById('galeriaExistenteWrapper').style.display = 'none';
  document.getElementById('btnSalvarEvento').textContent = 'Salvar Evento e Fotos';
  document.getElementById('statusEditorEvento').style.display = 'none';
}

// Salvar configurações da página eventos.php
document.getElementById('formConfigEventos').addEventListener('submit', async function(e) {
  e.preventDefault();
  const status = document.getElementById('statusConfigEv');
  const formData = new FormData(this);
  formData.append('acao', 'salvar_config');

  try {
    const resp = await fetch('assets/php/salvar_evento.php', { method: 'POST', body: formData });
    const json = await resp.json();
    status.style.display = 'block';
    status.style.color = json.sucesso ? '#16A34A' : '#DC2626';
    status.textContent = json.mensagem;
  } catch {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Erro ao salvar configurações.';
  }
});

// Salvar evento + galeria
document.getElementById('formEditorEvento').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('btnSalvarEvento');
  const status = document.getElementById('statusEditorEvento');
  const formData = new FormData(this);
  formData.append('acao', 'salvar_evento');

  btn.disabled = true;
  btn.textContent = 'Salvando...';
  status.style.display = 'none';

  try {
    const resp = await fetch('assets/php/salvar_evento.php', { method: 'POST', body: formData });
    const textoBruto = await resp.text();
    let json;
    try { json = JSON.parse(textoBruto); } catch { throw new Error(`HTTP ${resp.status} — ${textoBruto.substring(0, 180)}`); }

    status.style.display = 'block';
    if (json.sucesso) {
      status.style.color = '#16A34A';
      status.textContent = json.mensagem + ' Atualizando...';
      setTimeout(() => window.location.reload(), 800);
    } else {
      status.style.color = '#DC2626';
      status.textContent = json.mensagem || 'Erro ao salvar evento.';
    }
  } catch (err) {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Falha: ' + err.message;
  } finally {
    btn.disabled = false;
  }
});

async function alternarVisibilidadeEvento(id, novoStatus) {
  const formData = new FormData();
  formData.append('acao', 'alternar_status');
  formData.append('id', id);
  formData.append('status', novoStatus);

  const resp = await fetch('assets/php/salvar_evento.php', { method: 'POST', body: formData });
  const json = await resp.json();
  if (json.sucesso) window.location.reload();
  else alert(json.mensagem || 'Erro ao alterar status.');
}

async function removerFotoExistente(fotoId) {
  if (!confirm('Remover esta foto da galeria?')) return;
  const formData = new FormData();
  formData.append('acao', 'excluir_foto');
  formData.append('foto_id', fotoId);

  const resp = await fetch('assets/php/salvar_evento.php', { method: 'POST', body: formData });
  const json = await resp.json();
  if (json.sucesso) {
    const card = document.getElementById('foto-card-' + fotoId);
    if (card) card.remove();
  } else {
    alert(json.mensagem || 'Erro ao remover foto.');
  }
}

async function excluirEvento(id, titulo) {
  if (!confirm(`Excluir permanentemente o evento "${titulo}" e todas as suas fotos?`)) return;
  const formData = new FormData();
  formData.append('acao', 'excluir_evento');
  formData.append('id', id);

  const resp = await fetch('assets/php/salvar_evento.php', { method: 'POST', body: formData });
  const json = await resp.json();
  if (json.sucesso) {
    const row = document.getElementById('ev-row-' + id);
    if (row) row.remove();
  } else {
    alert(json.mensagem || 'Erro ao excluir evento.');
  }
}
</script>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>