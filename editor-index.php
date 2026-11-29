<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'assets/php/conexao.php';

$topos = $pdo->query("SELECT * FROM site_topos ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];
if (empty($topos)) {
    $topos[] = [
        'hero_eyebrow'         => 'Associação Paraibana de Esclerose Múltipla',
        'hero_titulo'          => "Juntos somos\nmais Fortes",
        'hero_texto'           => 'Superando os desafios da Esclerose Múltipla com união e transparência. Trabalhamos todos os dias para romper barreiras no diagnóstico, no acesso a tratamentos e na inclusão social em toda a Paraíba.',
        'hero_btn_laranja'     => 'Saiba como Ajudar',
        'hero_btn_laranja_url' => '#doar',
        'hero_btn_azul'        => 'Conheça a Apbem',
        'hero_btn_azul_url'    => '#sessoes',
        'social_numero'        => '100+',
        'social_texto'         => 'Pessoas envolvidas',
        'hero_foto'            => 'assets/img/foto_hero.png',
        'hero_foto_alt'        => 'Integrantes da Apbem vestindo camisa Abrace a causa da Esclerose Múltipla',
        'evento_foto'          => 'assets/img/caravana-em.png',
        'evento_foto_alt'      => 'Participação na Caravana E.M.',
        'evento_titulo'        => 'Impacto na vida dos Paraibanos com Esclerose Múltipla',
        'evento_subtitulo'     => 'Participação na Caravana E.M., realizada pelo CREM',
        'evento_url'           => ''
    ];
}

$sessoes = $pdo->query("SELECT * FROM site_sessoes ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];
try {
    $artigosDisponiveis = $pdo->query("SELECT id, titulo, status FROM artigos ORDER BY data_publicacao DESC, id DESC")->fetchAll() ?: [];
} catch (PDOException $e) {
    $artigosDisponiveis = [];
}

include 'assets/php/topo.php';
?>

<style>
  .editor-item-box {
    border: 1px solid #CBD5E1;
    background: #F8FAFC;
    border-radius: 18px;
    padding: 22px;
    margin-bottom: 20px;
    position: relative;
  }

  .editor-item-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
    padding-bottom: 10px;
    border-bottom: 1px solid #E2E8F0;
    gap: 12px;
    flex-wrap: wrap;
  }

  .editor-item-badge {
    font-weight: 800;
    font-size: 1rem;
    color: #2578D9;
  }

  .editor-sub-box {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 16px;
    margin-top: 14px;
  }

  .editor-sub-box h4 {
    font-size: 0.9rem;
    color: #EB8C28;
    text-transform: uppercase;
    margin: 0 0 12px;
  }

  .btn-remover-bloco {
    background: #FEE2E2;
    color: #DC2626;
    border: 1px solid #FECACA;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.8rem;
    font-weight: 700;
    cursor: pointer;
  }

  .btn-remover-bloco:hover {
    background: #FCA5A5;
    color: #7F1D1D;
  }

  .check-lado-grupo {
    display: flex;
    gap: 18px;
    align-items: center;
    padding: 10px 14px;
    background: #FFFFFF;
    border: 2px solid #E2E8F0;
    border-radius: 12px;
  }

  .check-lado-label {
    display: inline-flex !important;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    cursor: pointer;
    font-weight: 700;
    color: #1E293B;
  }

  .check-lado-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    accent-color: #2578D9;
    cursor: pointer;
  }
</style>

<main class="admin-page">
  <div class="container">

    <div class="admin-header-bar">
      <div>
        <span class="hero-eyebrow">Área Administrativa</span>
        <h1 class="admin-page-title">Editor da Página Inicial (Home)</h1>
        <p class="admin-subtitle">
          Gerencie os <strong>Topos</strong> (ativa carrossel automático quando houver mais de 1) e crie as <strong>Sessões</strong> vinculadas aos artigos.
        </p>
      </div>

      <div style="display:flex; gap:10px; align-items:center; flex-shrink:0;">
        <a href="painel.php" class="btn-admin-novo" style="text-decoration:none;">&larr; Voltar ao Painel</a>
        <a href="index.php" target="_blank" class="pill-btn pill-azul">Visualizar Site</a>
      </div>
    </div>

    <form id="formEditorIndex" enctype="multipart/form-data">

      <!-- =========================================================
           PARTE 1: TOPOS (HERO / CARROSSEL)
           ========================================================= -->
      <section class="admin-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">
          <div>
            <h2 style="font-size:1.25rem; color:#0F172A; margin:0;">
              1. Topos da Capa (Carrossel Automático se &gt; 1)
            </h2>
            <p style="font-size:0.88rem; color:#64748B; margin:4px 0 0;">
              Com 1 topo cadastrado, ele aparece fixo. Ao adicionar 2 ou mais topos, a capa exibe controles de carrossel.
            </p>
          </div>

          <button type="button" class="pill-btn pill-azul" style="border:none; cursor:pointer;" onclick="adicionarTopo()">
            + Adicionar Topo
          </button>
        </div>

        <div id="listaTopos">
          <?php foreach ($topos as $tIdx => $topo): ?>
            <div class="editor-item-box topo-item-box" data-index="<?= $tIdx ?>">
              <div class="editor-item-header">
                <span class="editor-item-badge topo-badge">Topo / Slide #<?= $tIdx + 1 ?></span>
                <button type="button" class="btn-remover-bloco" onclick="removerTopo(this)">Remover Topo</button>
              </div>

              <div class="admin-row">
                <div class="admin-field">
                  <label>Subtítulo Superior (Eyebrow)</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_eyebrow]" value="<?= htmlspecialchars($topo['hero_eyebrow'] ?? '') ?>" required>
                </div>

                <div class="admin-field">
                  <label>Título Principal (use Enter para quebrar linha)</label>
                  <textarea name="topos[<?= $tIdx ?>][hero_titulo]" rows="2" required><?= htmlspecialchars($topo['hero_titulo'] ?? '') ?></textarea>
                </div>
              </div>

              <div class="admin-row">
                <div class="admin-field">
                  <label>Texto de Apresentação</label>
                  <textarea name="topos[<?= $tIdx ?>][hero_texto]" rows="3" required><?= htmlspecialchars($topo['hero_texto'] ?? '') ?></textarea>
                </div>
              </div>

              <!-- Botões e Links do Topo -->
              <div class="admin-row">
                <div class="admin-field">
                  <label>Texto Botão Laranja (vazio = oculto)</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_btn_laranja]" value="<?= htmlspecialchars($topo['hero_btn_laranja'] ?? '') ?>" placeholder="Ex: Saiba como Ajudar">
                </div>

                <div class="admin-field">
                  <label>Link Botão Laranja (use #doar para abrir o Pix)</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_btn_laranja_url]" value="<?= htmlspecialchars($topo['hero_btn_laranja_url'] ?? '#doar') ?>" placeholder="#doar ou artigo.php?id=1">
                </div>

                <div class="admin-field">
                  <label>Texto Botão Azul (vazio = oculto)</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_btn_azul]" value="<?= htmlspecialchars($topo['hero_btn_azul'] ?? '') ?>" placeholder="Ex: Conheça a Apbem">
                </div>

                <div class="admin-field">
                  <label>Link Botão Azul</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_btn_azul_url]" value="<?= htmlspecialchars($topo['hero_btn_azul_url'] ?? '#sessoes') ?>" placeholder="#sessoes ou artigo.php?id=1">
                </div>
              </div>

              <div class="admin-row">
                <div class="admin-field">
                  <label>Número de Impacto (Prova Social)</label>
                  <input type="text" name="topos[<?= $tIdx ?>][social_numero]" value="<?= htmlspecialchars($topo['social_numero'] ?? '100+') ?>">
                </div>

                <div class="admin-field">
                  <label>Legenda de Impacto</label>
                  <input type="text" name="topos[<?= $tIdx ?>][social_texto]" value="<?= htmlspecialchars($topo['social_texto'] ?? 'Pessoas envolvidas') ?>">
                </div>

                <div class="admin-field">
                  <label>Foto Principal do Topo</label>
                  <input type="file" name="topo_hero_upload[<?= $tIdx ?>]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_topo_hero_<?= $tIdx ?>')">
                  <input type="hidden" name="topos[<?= $tIdx ?>][hero_foto_atual]" value="<?= htmlspecialchars($topo['hero_foto'] ?? 'assets/img/foto_hero.png') ?>">
                  <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
                    <img id="prev_topo_hero_<?= $tIdx ?>" src="<?= htmlspecialchars($topo['hero_foto'] ?? 'assets/img/foto_hero.png') ?>" alt="Prévia" style="height:52px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
                    <small style="color:#64748B;"><?= htmlspecialchars($topo['hero_foto'] ?? '') ?></small>
                  </div>
                </div>

                <div class="admin-field">
                  <label>Descrição da Foto Principal</label>
                  <input type="text" name="topos[<?= $tIdx ?>][hero_foto_alt]" value="<?= htmlspecialchars($topo['hero_foto_alt'] ?? '') ?>">
                </div>
              </div>

              <!-- Card Azul em Destaque desse Topo -->
              <div class="editor-sub-box">
                <h4>Card Azul em Destaque deste Topo</h4>
                <div class="admin-row">
                  <div class="admin-field">
                    <label>Título do Card Azul</label>
                    <input type="text" name="topos[<?= $tIdx ?>][evento_titulo]" value="<?= htmlspecialchars($topo['evento_titulo'] ?? '') ?>">
                  </div>

                  <div class="admin-field">
                    <label>Subtítulo / Realização</label>
                    <input type="text" name="topos[<?= $tIdx ?>][evento_subtitulo]" value="<?= htmlspecialchars($topo['evento_subtitulo'] ?? '') ?>">
                  </div>

                  <div class="admin-field">
                    <label>Link ao clicar no Card (opcional)</label>
                    <input type="text" name="topos[<?= $tIdx ?>][evento_url]" value="<?= htmlspecialchars($topo['evento_url'] ?? '') ?>" placeholder="Ex: artigo.php?id=1 ou eventos.php">
                  </div>
                </div>

                <div class="admin-row" style="margin-bottom:0;">
                  <div class="admin-field">
                    <label>Imagem do Card Azul</label>
                    <input type="file" name="topo_evento_upload[<?= $tIdx ?>]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_topo_ev_<?= $tIdx ?>')">
                    <input type="hidden" name="topos[<?= $tIdx ?>][evento_foto_atual]" value="<?= htmlspecialchars($topo['evento_foto'] ?? 'assets/img/caravana-em.png') ?>">
                    <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
                      <img id="prev_topo_ev_<?= $tIdx ?>" src="<?= htmlspecialchars($topo['evento_foto'] ?? 'assets/img/caravana-em.png') ?>" alt="Prévia Card" style="height:48px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
                      <small style="color:#64748B;"><?= htmlspecialchars($topo['evento_foto'] ?? '') ?></small>
                    </div>
                  </div>

                  <div class="admin-field">
                    <label>Descrição da Imagem do Card</label>
                    <input type="text" name="topos[<?= $tIdx ?>][evento_foto_alt]" value="<?= htmlspecialchars($topo['evento_foto_alt'] ?? '') ?>">
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </section>

      <!-- =========================================================
           PARTE 2: SESSÕES DA PÁGINA INICIAL
           ========================================================= -->
      <section class="admin-card">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">
          <div>
            <h2 style="font-size:1.25rem; color:#0F172A; margin:0;">
              2. Sessões da Página Inicial
            </h2>
            <p style="font-size:0.88rem; color:#64748B; margin:4px 0 0;">
              Crie cada sessão com sua capa, defina o lado da imagem (Esquerda ou Direita) e escolha para qual artigo o botão vai apontar.
            </p>
          </div>

          <button type="button" class="pill-btn pill-laranja" style="border:none; cursor:pointer;" onclick="adicionarSessao()">
            + Adicionar Sessão
          </button>
        </div>

        <div id="listaSessoes">
          <?php if (empty($sessoes)): ?>
            <p id="avisoSemSessao" style="text-align:center; color:#64748B; padding:24px; border:1px dashed #CBD5E1; border-radius:12px;">
              Nenhuma sessão adicionada ainda. Clique em <strong>+ Adicionar Sessão</strong> para criar a primeira.
            </p>
          <?php else: ?>
            <?php foreach ($sessoes as $sIdx => $sessao): ?>
              <?php $posAtual = ($sessao['posicao_imagem'] ?? 'esquerda') === 'direita' ? 'direita' : 'esquerda'; ?>
              <div class="editor-item-box sessao-item-box" data-index="<?= $sIdx ?>">
                <div class="editor-item-header">
                  <span class="editor-item-badge sessao-badge">Sessão #<?= $sIdx + 1 ?></span>
                  <button type="button" class="btn-remover-bloco" onclick="removerSessao(this)">Remover Sessão</button>
                </div>

                <div class="admin-row">
                  <div class="admin-field">
                    <label>Etiqueta Superior (Eyebrow)</label>
                    <input type="text" name="sessoes[<?= $sIdx ?>][eyebrow]" value="<?= htmlspecialchars($sessao['eyebrow'] ?? 'Sobre a Apbem') ?>">
                  </div>

                  <div class="admin-field">
                    <label>Título da Sessão *</label>
                    <input type="text" name="sessoes[<?= $sIdx ?>][titulo]" value="<?= htmlspecialchars($sessao['titulo'] ?? '') ?>" required>
                  </div>
                </div>

                <div class="admin-row">
                  <div class="admin-field">
                    <label>Texto da Sessão *</label>
                    <textarea name="sessoes[<?= $sIdx ?>][texto]" rows="3" required><?= htmlspecialchars($sessao['texto'] ?? '') ?></textarea>
                  </div>
                </div>

                <!-- Capa da Sessão + Checkbox Esquerda / Direita -->
                <div class="admin-row">
                  <div class="admin-field">
                    <label>Imagem de Capa da Sessão</label>
                    <input type="file" name="sessao_foto_upload[<?= $sIdx ?>]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_sessao_<?= $sIdx ?>')">
                    <input type="hidden" name="sessoes[<?= $sIdx ?>][foto_atual]" value="<?= htmlspecialchars($sessao['foto'] ?? 'assets/img/sobre-apbem.jpg') ?>">
                    <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
                      <img id="prev_sessao_<?= $sIdx ?>" src="<?= htmlspecialchars($sessao['foto'] ?? 'assets/img/sobre-apbem.jpg') ?>" alt="Prévia Sessão" style="height:56px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
                      <small style="color:#64748B;"><?= htmlspecialchars($sessao['foto'] ?? '') ?></small>
                    </div>
                  </div>

                  <div class="admin-field">
                    <label>Descrição da Imagem (Acessibilidade)</label>
                    <input type="text" name="sessoes[<?= $sIdx ?>][foto_alt]" value="<?= htmlspecialchars($sessao['foto_alt'] ?? '') ?>">
                  </div>

                  <div class="admin-field">
                    <label>Posição da Imagem na Sessão</label>
                    <input type="hidden" name="sessoes[<?= $sIdx ?>][posicao_imagem]" id="pos_img_val_<?= $sIdx ?>" value="<?= $posAtual ?>">
                    <div class="check-lado-grupo">
                      <label class="check-lado-label">
                        <input type="checkbox" class="chk-pos-<?= $sIdx ?>" value="esquerda" <?= $posAtual === 'esquerda' ? 'checked' : '' ?> onchange="alternarPosicaoImagem(this, <?= $sIdx ?>)">
                        Esquerda
                      </label>
                      <label class="check-lado-label">
                        <input type="checkbox" class="chk-pos-<?= $sIdx ?>" value="direita" <?= $posAtual === 'direita' ? 'checked' : '' ?> onchange="alternarPosicaoImagem(this, <?= $sIdx ?>)">
                        Direita
                      </label>
                    </div>
                  </div>
                </div>

                <!-- Vínculo com Artigos e Botões -->
                <div class="editor-sub-box">
                  <h4>Botões e Destino de Artigo da Sessão</h4>
                  <div class="admin-row">
                    <div class="admin-field">
                      <label>Texto Botão Laranja (vazio = oculto)</label>
                      <input type="text" name="sessoes[<?= $sIdx ?>][btn_laranja]" value="<?= htmlspecialchars($sessao['btn_laranja'] ?? '') ?>" placeholder="Ex: Nossa atuação">
                    </div>

                    <div class="admin-field">
                      <label>Artigo ou Link do Botão Laranja</label>
                      <select onchange="aplicarLinkArtigo(this, 'sessao_laranja_url_<?= $sIdx ?>')" style="margin-bottom:6px;">
                        <option value="">-- Escolher Artigo para o Botão Laranja --</option>
                        <?php foreach ($artigosDisponiveis as $artOp): ?>
                          <?php $urlArt = 'artigo.php?id=' . (int)$artOp['id']; ?>
                          <option value="<?= htmlspecialchars($urlArt) ?>" <?= ($sessao['btn_laranja_url'] ?? '') === $urlArt ? 'selected' : '' ?>>
                            #<?= (int)$artOp['id'] ?> — <?= htmlspecialchars($artOp['titulo']) ?> (<?= htmlspecialchars($artOp['status']) ?>)
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <input type="text" id="sessao_laranja_url_<?= $sIdx ?>" name="sessoes[<?= $sIdx ?>][btn_laranja_url]" value="<?= htmlspecialchars($sessao['btn_laranja_url'] ?? '') ?>" placeholder="artigo.php?id=1 ou URL">
                    </div>
                  </div>

                  <div class="admin-row" style="margin-bottom:0;">
                    <div class="admin-field">
                      <label>Texto Botão Azul (vazio = oculto)</label>
                      <input type="text" name="sessoes[<?= $sIdx ?>][btn_azul]" value="<?= htmlspecialchars($sessao['btn_azul'] ?? '') ?>" placeholder="Ex: Transparência">
                    </div>

                    <div class="admin-field">
                      <label>Artigo ou Link do Botão Azul</label>
                      <select onchange="aplicarLinkArtigo(this, 'sessao_azul_url_<?= $sIdx ?>')" style="margin-bottom:6px;">
                        <option value="">-- Escolher Artigo para o Botão Azul --</option>
                        <?php foreach ($artigosDisponiveis as $artOp): ?>
                          <?php $urlArt = 'artigo.php?id=' . (int)$artOp['id']; ?>
                          <option value="<?= htmlspecialchars($urlArt) ?>" <?= ($sessao['btn_azul_url'] ?? '') === $urlArt ? 'selected' : '' ?>>
                            #<?= (int)$artOp['id'] ?> — <?= htmlspecialchars($artOp['titulo']) ?> (<?= htmlspecialchars($artOp['status']) ?>)
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <input type="text" id="sessao_azul_url_<?= $sIdx ?>" name="sessoes[<?= $sIdx ?>][btn_azul_url]" value="<?= htmlspecialchars($sessao['btn_azul_url'] ?? '') ?>" placeholder="artigo.php?id=2 ou URL">
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <div class="admin-actions" style="margin-top:24px;">
          <button type="submit" id="btnSalvarIndex" class="btn-admin-salvar">
            Salvar e Publicar na Página Inicial
          </button>
          <a href="painel.php" class="btn-admin-novo" style="text-decoration:none;">
            Cancelar
          </a>
        </div>

        <p id="statusEditorIndex" style="display:none; margin:14px 0 0; font-weight:700; font-size:0.95rem;"></p>
      </section>

    </form>

  </div>
</main>

<script>
let contadorTopos = <?= count($topos) ?>;
let contadorSessoes = <?= count($sessoes) ?>;
const listaArtigosIndex = <?= json_encode($artigosDisponiveis, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

function previewImagem(input, idImg) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => document.getElementById(idImg).src = e.target.result;
    reader.readAsDataURL(input.files[0]);
  }
}

function alternarPosicaoImagem(checkbox, idx) {
  const todos = document.querySelectorAll('.chk-pos-' + idx);
  todos.forEach(cb => {
    if (cb !== checkbox) cb.checked = false;
  });
  if (!checkbox.checked) {
    checkbox.checked = true;
  }
  document.getElementById('pos_img_val_' + idx).value = checkbox.value;
}

function aplicarLinkArtigo(selectEl, idInputDestino) {
  if (selectEl.value) {
    document.getElementById(idInputDestino).value = selectEl.value;
  }
}

function gerarOpcoesArtigos(placeholder) {
  let html = `<option value="">${placeholder}</option>`;
  listaArtigosIndex.forEach(art => {
    const t = String(art.titulo || '').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    html += `<option value="artigo.php?id=${art.id}">#${art.id} — ${t} (${art.status})</option>`;
  });
  return html;
}

/* ==================== TOPOS (CARROSSEL) ==================== */
function adicionarTopo() {
  const idx = contadorTopos++;
  const container = document.getElementById('listaTopos');
  const div = document.createElement('div');
  div.className = 'editor-item-box topo-item-box';
  div.dataset.index = idx;

  div.innerHTML = `
    <div class="editor-item-header">
      <span class="editor-item-badge topo-badge">Topo / Slide #${container.querySelectorAll('.topo-item-box').length + 1}</span>
      <button type="button" class="btn-remover-bloco" onclick="removerTopo(this)">Remover Topo</button>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Subtítulo Superior (Eyebrow)</label>
        <input type="text" name="topos[${idx}][hero_eyebrow]" value="Associação Paraibana de Esclerose Múltipla" required>
      </div>
      <div class="admin-field">
        <label>Título Principal (use Enter para quebrar linha)</label>
        <textarea name="topos[${idx}][hero_titulo]" rows="2" required></textarea>
      </div>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Texto de Apresentação</label>
        <textarea name="topos[${idx}][hero_texto]" rows="3" required></textarea>
      </div>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Texto Botão Laranja (vazio = oculto)</label>
        <input type="text" name="topos[${idx}][hero_btn_laranja]" placeholder="Ex: Saiba como Ajudar">
      </div>
      <div class="admin-field">
        <label>Link Botão Laranja (use #doar para abrir o Pix)</label>
        <input type="text" name="topos[${idx}][hero_btn_laranja_url]" value="#doar">
      </div>
      <div class="admin-field">
        <label>Texto Botão Azul (vazio = oculto)</label>
        <input type="text" name="topos[${idx}][hero_btn_azul]" placeholder="Ex: Saiba mais">
      </div>
      <div class="admin-field">
        <label>Link Botão Azul</label>
        <input type="text" name="topos[${idx}][hero_btn_azul_url]" value="#sessoes">
      </div>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Número de Impacto (Prova Social)</label>
        <input type="text" name="topos[${idx}][social_numero]" value="100+">
      </div>
      <div class="admin-field">
        <label>Legenda de Impacto</label>
        <input type="text" name="topos[${idx}][social_texto]" value="Pessoas envolvidas">
      </div>
      <div class="admin-field">
        <label>Foto Principal do Topo</label>
        <input type="file" name="topo_hero_upload[${idx}]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_topo_hero_${idx}')">
        <input type="hidden" name="topos[${idx}][hero_foto_atual]" value="assets/img/foto_hero.png">
        <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
          <img id="prev_topo_hero_${idx}" src="assets/img/foto_hero.png" alt="Prévia" style="height:52px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
          <small style="color:#64748B;">Selecione uma imagem</small>
        </div>
      </div>
      <div class="admin-field">
        <label>Descrição da Foto Principal</label>
        <input type="text" name="topos[${idx}][hero_foto_alt]">
      </div>
    </div>

    <div class="editor-sub-box">
      <h4>Card Azul em Destaque deste Topo</h4>
      <div class="admin-row">
        <div class="admin-field">
          <label>Título do Card Azul</label>
          <input type="text" name="topos[${idx}][evento_titulo]">
        </div>
        <div class="admin-field">
          <label>Subtítulo / Realização</label>
          <input type="text" name="topos[${idx}][evento_subtitulo]">
        </div>
        <div class="admin-field">
          <label>Link ao clicar no Card (opcional)</label>
          <input type="text" name="topos[${idx}][evento_url]" placeholder="Ex: artigo.php?id=1">
        </div>
      </div>

      <div class="admin-row" style="margin-bottom:0;">
        <div class="admin-field">
          <label>Imagem do Card Azul</label>
          <input type="file" name="topo_evento_upload[${idx}]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_topo_ev_${idx}')">
          <input type="hidden" name="topos[${idx}][evento_foto_atual]" value="assets/img/caravana-em.png">
          <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
            <img id="prev_topo_ev_${idx}" src="assets/img/caravana-em.png" alt="Prévia Card" style="height:48px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
            <small style="color:#64748B;">Selecione uma imagem</small>
          </div>
        </div>
        <div class="admin-field">
          <label>Descrição da Imagem do Card</label>
          <input type="text" name="topos[${idx}][evento_foto_alt]">
        </div>
      </div>
    </div>
  `;

  container.appendChild(div);
  renumerarItens();
}

function removerTopo(btn) {
  const container = document.getElementById('listaTopos');
  if (container.querySelectorAll('.topo-item-box').length <= 1) {
    alert('A página inicial precisa ter pelo menos 1 Topo cadastrado.');
    return;
  }
  btn.closest('.topo-item-box').remove();
  renumerarItens();
}

/* ==================== SESSÕES ==================== */
function adicionarSessao() {
  const aviso = document.getElementById('avisoSemSessao');
  if (aviso) aviso.remove();

  const idx = contadorSessoes++;
  const container = document.getElementById('listaSessoes');
  const div = document.createElement('div');
  div.className = 'editor-item-box sessao-item-box';
  div.dataset.index = idx;

  div.innerHTML = `
    <div class="editor-item-header">
      <span class="editor-item-badge sessao-badge">Sessão #${container.querySelectorAll('.sessao-item-box').length + 1}</span>
      <button type="button" class="btn-remover-bloco" onclick="removerSessao(this)">Remover Sessão</button>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Etiqueta Superior (Eyebrow)</label>
        <input type="text" name="sessoes[${idx}][eyebrow]" value="Sobre a Apbem">
      </div>
      <div class="admin-field">
        <label>Título da Sessão *</label>
        <input type="text" name="sessoes[${idx}][titulo]" required>
      </div>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Texto da Sessão *</label>
        <textarea name="sessoes[${idx}][texto]" rows="3" required></textarea>
      </div>
    </div>

    <div class="admin-row">
      <div class="admin-field">
        <label>Imagem de Capa da Sessão</label>
        <input type="file" name="sessao_foto_upload[${idx}]" accept="image/jpeg,image/png,image/webp" onchange="previewImagem(this, 'prev_sessao_${idx}')">
        <input type="hidden" name="sessoes[${idx}][foto_atual]" value="assets/img/sobre-apbem.jpg">
        <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
          <img id="prev_sessao_${idx}" src="assets/img/sobre-apbem.jpg" alt="Prévia Sessão" style="height:56px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
          <small style="color:#64748B;">Selecione uma imagem</small>
        </div>
      </div>

      <div class="admin-field">
        <label>Descrição da Imagem (Acessibilidade)</label>
        <input type="text" name="sessoes[${idx}][foto_alt]">
      </div>

      <div class="admin-field">
        <label>Posição da Imagem na Sessão</label>
        <input type="hidden" name="sessoes[${idx}][posicao_imagem]" id="pos_img_val_${idx}" value="esquerda">
        <div class="check-lado-grupo">
          <label class="check-lado-label">
            <input type="checkbox" class="chk-pos-${idx}" value="esquerda" checked onchange="alternarPosicaoImagem(this, ${idx})">
            Esquerda
          </label>
          <label class="check-lado-label">
            <input type="checkbox" class="chk-pos-${idx}" value="direita" onchange="alternarPosicaoImagem(this, ${idx})">
            Direita
          </label>
        </div>
      </div>
    </div>

    <div class="editor-sub-box">
      <h4>Botões e Destino de Artigo da Sessão</h4>
      <div class="admin-row">
        <div class="admin-field">
          <label>Texto Botão Laranja (vazio = oculto)</label>
          <input type="text" name="sessoes[${idx}][btn_laranja]" placeholder="Ex: Nossa atuação">
        </div>
        <div class="admin-field">
          <label>Artigo ou Link do Botão Laranja</label>
          <select onchange="aplicarLinkArtigo(this, 'sessao_laranja_url_${idx}')" style="margin-bottom:6px;">
            ${gerarOpcoesArtigos('-- Escolher Artigo para o Botão Laranja --')}
          </select>
          <input type="text" id="sessao_laranja_url_${idx}" name="sessoes[${idx}][btn_laranja_url]" placeholder="artigo.php?id=1 ou URL">
        </div>
      </div>

      <div class="admin-row" style="margin-bottom:0;">
        <div class="admin-field">
          <label>Texto Botão Azul (vazio = oculto)</label>
          <input type="text" name="sessoes[${idx}][btn_azul]" placeholder="Ex: Transparência">
        </div>
        <div class="admin-field">
          <label>Artigo ou Link do Botão Azul</label>
          <select onchange="aplicarLinkArtigo(this, 'sessao_azul_url_${idx}')" style="margin-bottom:6px;">
            ${gerarOpcoesArtigos('-- Escolher Artigo para o Botão Azul --')}
          </select>
          <input type="text" id="sessao_azul_url_${idx}" name="sessoes[${idx}][btn_azul_url]" placeholder="artigo.php?id=2 ou URL">
        </div>
      </div>
    </div>
  `;

  container.appendChild(div);
  renumerarItens();
}

function removerSessao(btn) {
  btn.closest('.sessao-item-box').remove();
  renumerarItens();

  const container = document.getElementById('listaSessoes');
  if (container.querySelectorAll('.sessao-item-box').length === 0) {
    container.innerHTML = `
      <p id="avisoSemSessao" style="text-align:center; color:#64748B; padding:24px; border:1px dashed #CBD5E1; border-radius:12px;">
        Nenhuma sessão adicionada ainda. Clique em <strong>+ Adicionar Sessão</strong> para criar a primeira.
      </p>
    `;
  }
}

function renumerarItens() {
  document.querySelectorAll('#listaTopos .topo-item-box').forEach((box, idx) => {
    const b = box.querySelector('.topo-badge');
    if (b) b.textContent = `Topo / Slide #${idx + 1}`;
  });
  document.querySelectorAll('#listaSessoes .sessao-item-box').forEach((box, idx) => {
    const b = box.querySelector('.sessao-badge');
    if (b) b.textContent = `Sessão #${idx + 1}`;
  });
}

document.getElementById('formEditorIndex').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('btnSalvarIndex');
  const status = document.getElementById('statusEditorIndex');
  const formData = new FormData(this);

  btn.disabled = true;
  btn.textContent = 'Salvando...';
  status.style.display = 'none';

  try {
    const resp = await fetch('assets/php/salvar_index.php', { method: 'POST', body: formData });
    const textoBruto = await resp.text();
    let json;
    try { json = JSON.parse(textoBruto); } catch { throw new Error(`HTTP ${resp.status} — ${textoBruto.substring(0, 180)}`); }

    status.style.display = 'block';
    if (json.sucesso) {
      status.style.color = '#16A34A';
      status.textContent = json.mensagem;
    } else {
      status.style.color = '#DC2626';
      status.textContent = json.mensagem || 'Erro ao salvar alterações.';
    }
  } catch (err) {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Falha: ' + err.message;
  } finally {
    btn.disabled = false;
    btn.textContent = 'Salvar e Publicar na Página Inicial';
  }
});
</script>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>