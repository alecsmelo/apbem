<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'assets/php/conexao.php';

try {
    $artigos = $pdo->query("SELECT * FROM artigos ORDER BY data_publicacao DESC, id DESC")->fetchAll() ?: [];
} catch (PDOException $e) {
    $artigos = [];
}

include 'assets/php/topo.php';
?>

<style>
  .rich-toolbar {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    padding: 8px 10px;
    background: #F1F5F9;
    border: 2px solid #E2E8F0;
    border-bottom: none;
    border-radius: 12px 12px 0 0;
  }
  .rich-toolbar button {
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    padding: 5px 11px;
    font-size: 0.85rem;
    font-weight: 700;
    color: #1E293B;
    cursor: pointer;
  }
  .rich-toolbar button:hover { background: #E2E8F0; }
  .rich-editor {
    min-height: 240px;
    padding: 14px 16px;
    border: 2px solid #E2E8F0;
    border-radius: 0 0 12px 12px;
    background: #FFFFFF;
    font-family: inherit;
    font-size: 0.98rem;
    line-height: 1.65;
    color: #0F172A;
    outline: none;
  }
  .rich-editor:focus { border-color: #2578D9; }
  .rich-editor h3 { font-size: 1.25rem; color: #1E293B; margin: 14px 0 6px; }
  .rich-editor blockquote { border-left: 4px solid #EB8C28; padding-left: 14px; color: #475569; font-style: italic; margin: 10px 0; }
  .rich-editor ul, .rich-editor ol { padding-left: 24px; margin: 8px 0; }
  .artigos-lista { display: flex; flex-direction: column; gap: 14px; }
  .artigo-item-row {
    display: flex; justify-content: space-between; align-items: center;
    gap: 16px; padding: 16px; border: 1px solid #E2E8F0; border-radius: 16px;
    background: #F8FAFC; flex-wrap: wrap;
  }
  .artigo-item-info { display: flex; align-items: center; gap: 14px; flex: 1; min-width: 240px; }
  .artigo-item-thumb { width: 72px; height: 54px; border-radius: 10px; object-fit: cover; border: 1px solid #CBD5E1; flex-shrink: 0; }
  .badge-status { display: inline-block; font-size: 0.72rem; font-weight: 700; text-transform: uppercase; padding: 2px 10px; border-radius: 999px; }
  .badge-publicado { background: #DCFCE7; color: #15803D; }
  .badge-rascunho { background: #FEF3C7; color: #B45309; }
  .btn-acao-mini { border: none; border-radius: 999px; padding: 8px 16px; font-size: 0.82rem; font-weight: 700; cursor: pointer; }
  .btn-editar-mini { background: #DBEAFE; color: #1D4ED8; }
  .btn-excluir-mini { background: #FEE2E2; color: #DC2626; }
</style>

<main class="admin-page">
  <div class="container">

    <div class="admin-header-bar">
      <div>
        <span class="hero-eyebrow">Área Administrativa</span>
        <h1 class="admin-page-title">Editor de Artigos</h1>
        <p class="admin-subtitle">
          Crie, edite e publique matérias que poderão ser vinculadas às Sessões e aos botões da Página Inicial.
        </p>
      </div>

      <div style="display:flex; gap:10px; align-items:center; flex-shrink:0;">
        <a href="painel.php" class="btn-admin-novo" style="text-decoration:none;">&larr; Voltar ao Painel</a>
        <a href="artigos.php" target="_blank" class="pill-btn pill-azul">Ver Artigos no Site</a>
      </div>
    </div>

    <section class="admin-card">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">
        <h2 id="tituloFormularioArtigo" style="font-size:1.2rem; color:#0F172A; margin:0;">Novo Artigo</h2>
        <button type="button" class="btn-admin-novo" style="padding:8px 16px; font-size:0.85rem;" onclick="limparFormularioArtigo()">
          + Limpar / Novo Artigo
        </button>
      </div>

      <form id="formEditorArtigo" enctype="multipart/form-data">
        <input type="hidden" id="artigo_id" name="id" value="">

        <div class="admin-row">
          <div class="admin-field" style="grid-column: span 2;">
            <label for="artigo_titulo">Título do Artigo *</label>
            <input type="text" id="artigo_titulo" name="titulo" required>
          </div>

          <div class="admin-field">
            <label for="artigo_categoria">Categoria</label>
            <select id="artigo_categoria" name="categoria">
              <option value="Informativo">Informativo</option>
              <option value="Institucional">Institucional</option>
              <option value="Direitos e Benefícios">Direitos e Benefícios</option>
              <option value="Saúde e Bem-estar">Saúde e Bem-estar</option>
              <option value="Notícias APBEM">Notícias APBEM</option>
              <option value="Tratamentos">Tratamentos</option>
            </select>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="artigo_autor">Autor(a)</label>
            <input type="text" id="artigo_autor" name="autor" value="Equipe APBEM">
          </div>

          <div class="admin-field">
            <label for="artigo_data">Data de Publicação</label>
            <input type="date" id="artigo_data" name="data_publicacao" value="<?= date('Y-m-d') ?>">
          </div>

          <div class="admin-field">
            <label for="artigo_status">Status</label>
            <select id="artigo_status" name="status">
              <option value="publicado" selected>Publicado (Visível no site)</option>
              <option value="rascunho">Rascunho (Oculto)</option>
            </select>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="artigo_resumo">Resumo / Chamada Curta</label>
            <textarea id="artigo_resumo" name="resumo" rows="2"></textarea>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="capa_upload">Imagem de Capa (JPG, PNG ou WebP)</label>
            <input type="file" id="capa_upload" name="capa_upload" accept="image/jpeg,image/png,image/webp" onchange="previewCapaArtigo(this)">
            <input type="hidden" id="capa_atual" name="capa_atual" value="assets/img/sobre-apbem.jpg">
            <div style="margin-top:8px; display:flex; align-items:center; gap:10px;">
              <img id="prev_capa_artigo" src="assets/img/sobre-apbem.jpg" alt="Prévia Capa" style="height:56px; border-radius:8px; border:1px solid #CBD5E1; object-fit:cover;">
              <small id="texto_capa_atual" style="color:#64748B;">assets/img/sobre-apbem.jpg</small>
            </div>
          </div>

          <div class="admin-field">
            <label for="capa_alt">Descrição da Imagem (Acessibilidade)</label>
            <input type="text" id="capa_alt" name="capa_alt">
          </div>
        </div>

        <div class="admin-field" style="margin-bottom:20px;">
          <label>Conteúdo do Artigo *</label>
          <div class="rich-toolbar">
            <button type="button" onclick="formatarTexto('bold')"><strong>B</strong></button>
            <button type="button" onclick="formatarTexto('italic')"><em>I</em></button>
            <button type="button" onclick="formatarTexto('underline')"><u>U</u></button>
            <button type="button" onclick="formatarBloco('H3')">Subtítulo</button>
            <button type="button" onclick="formatarBloco('P')">Parágrafo</button>
            <button type="button" onclick="formatarTexto('insertUnorderedList')">&bull; Lista</button>
            <button type="button" onclick="formatarBloco('BLOCKQUOTE')">&ldquo; Citação</button>
            <button type="button" onclick="inserirLink()">Link</button>
          </div>
          <div id="editorConteudoVisual" class="rich-editor" contenteditable="true"></div>
          <textarea id="artigo_conteudo" name="conteudo" style="display:none;"></textarea>
        </div>

        <div class="admin-actions">
          <button type="submit" id="btnSalvarArtigo" class="btn-admin-salvar">Salvar Artigo</button>
          <button type="button" class="btn-admin-novo" onclick="limparFormularioArtigo()">Cancelar Edição</button>
        </div>

        <p id="statusEditorArtigo" style="display:none; margin:14px 0 0; font-weight:700; font-size:0.95rem;"></p>
      </form>
    </section>

    <section class="admin-card">
      <h2 style="font-size:1.2rem; color:#0F172A; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
        Artigos Cadastrados (<?= count($artigos) ?>)
      </h2>

      <?php if (empty($artigos)): ?>
        <p style="text-align:center; color:#64748B; padding:24px; border:1px dashed #CBD5E1; border-radius:12px;">
          Nenhum artigo cadastrado ainda.
        </p>
      <?php else: ?>
        <div class="artigos-lista">
          <?php foreach ($artigos as $art): ?>
            <article class="artigo-item-row" id="row-<?= (int)$art['id'] ?>">
              <div class="artigo-item-info">
                <img src="<?= htmlspecialchars($art['capa']) ?>" alt="" class="artigo-item-thumb">
                <div>
                  <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:4px;">
                    <span class="badge-status <?= $art['status'] === 'publicado' ? 'badge-publicado' : 'badge-rascunho' ?>">
                      <?= htmlspecialchars($art['status']) ?>
                    </span>
                    <small style="color:#64748B; font-weight:600;">
                      ID #<?= (int)$art['id'] ?> &bull; <?= htmlspecialchars($art['categoria']) ?> &bull; <?= date('d/m/Y', strtotime($art['data_publicacao'])) ?>
                    </small>
                  </div>
                  <h3 style="font-size:1rem; color:#0F172A; margin:0 0 2px;"><?= htmlspecialchars($art['titulo']) ?></h3>
                  <small style="color:#475569;">Por <?= htmlspecialchars($art['autor']) ?></small>
                </div>
              </div>

              <div style="display:flex; gap:8px; align-items:center;">
                <a href="artigo.php?id=<?= (int)$art['id'] ?>" target="_blank" class="btn-acao-mini" style="background:#E2E8F0; color:#334155;">Ver</a>
                <button type="button" class="btn-acao-mini btn-editar-mini"
                        onclick='carregarArtigoParaEdicao(<?= json_encode($art, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                  Editar
                </button>
                <button type="button" class="btn-acao-mini btn-excluir-mini"
                        onclick="excluirArtigo(<?= (int)$art['id'] ?>, '<?= htmlspecialchars($art['titulo'], ENT_QUOTES) ?>')">
                  Excluir
                </button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>

  </div>
</main>

<script>
function formatarTexto(cmd) { document.execCommand(cmd, false, null); document.getElementById('editorConteudoVisual').focus(); }
function formatarBloco(tag) { document.execCommand('formatBlock', false, tag); document.getElementById('editorConteudoVisual').focus(); }
function inserirLink() {
  const url = prompt('Digite o endereço do link:', 'https://');
  if (url) document.execCommand('createLink', false, url);
}
function previewCapaArtigo(input) {
  if (input.files && input.files[0]) {
    const reader = new FileReader();
    reader.onload = e => document.getElementById('prev_capa_artigo').src = e.target.result;
    reader.readAsDataURL(input.files[0]);
  }
}

function carregarArtigoParaEdicao(art) {
  document.getElementById('tituloFormularioArtigo').textContent = 'Editando Artigo #' + art.id;
  document.getElementById('artigo_id').value = art.id || '';
  document.getElementById('artigo_titulo').value = art.titulo || '';
  document.getElementById('artigo_categoria').value = art.categoria || 'Informativo';
  document.getElementById('artigo_autor').value = art.autor || 'Equipe APBEM';
  document.getElementById('artigo_data').value = art.data_publicacao || '';
  document.getElementById('artigo_status').value = art.status || 'publicado';
  document.getElementById('artigo_resumo').value = art.resumo || '';
  document.getElementById('capa_atual').value = art.capa || 'assets/img/sobre-apbem.jpg';
  document.getElementById('capa_alt').value = art.capa_alt || '';
  document.getElementById('prev_capa_artigo').src = art.capa || 'assets/img/sobre-apbem.jpg';
  document.getElementById('texto_capa_atual').textContent = art.capa || 'assets/img/sobre-apbem.jpg';
  document.getElementById('editorConteudoVisual').innerHTML = art.conteudo || '';
  document.getElementById('btnSalvarArtigo').textContent = 'Atualizar Artigo';
  window.scrollTo({ top: 0, behavior: 'smooth' });
}

function limparFormularioArtigo() {
  document.getElementById('formEditorArtigo').reset();
  document.getElementById('tituloFormularioArtigo').textContent = 'Novo Artigo';
  document.getElementById('artigo_id').value = '';
  document.getElementById('capa_atual').value = 'assets/img/sobre-apbem.jpg';
  document.getElementById('prev_capa_artigo').src = 'assets/img/sobre-apbem.jpg';
  document.getElementById('texto_capa_atual').textContent = 'assets/img/sobre-apbem.jpg';
  document.getElementById('editorConteudoVisual').innerHTML = '';
  document.getElementById('btnSalvarArtigo').textContent = 'Salvar Artigo';
  document.getElementById('statusEditorArtigo').style.display = 'none';
}

document.getElementById('formEditorArtigo').addEventListener('submit', async function(e) {
  e.preventDefault();
  const status = document.getElementById('statusEditorArtigo');
  const textoPuro = document.getElementById('editorConteudoVisual').textContent.trim();

  if (!textoPuro) {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Escreva o conteúdo do artigo antes de salvar.';
    return;
  }

  document.getElementById('artigo_conteudo').value = document.getElementById('editorConteudoVisual').innerHTML.trim();

  const btn = document.getElementById('btnSalvarArtigo');
  const formData = new FormData(this);
  formData.append('acao', 'salvar');

  btn.disabled = true;
  btn.textContent = 'Salvando...';
  status.style.display = 'none';

  try {
    const resp = await fetch('assets/php/salvar_artigo.php', { method: 'POST', body: formData });
    const textoBruto = await resp.text();
    let json;
    try { json = JSON.parse(textoBruto); } catch { throw new Error(`HTTP ${resp.status} — ${textoBruto.substring(0, 180)}`); }

    status.style.display = 'block';
    if (json.sucesso) {
      status.style.color = '#16A34A';
      status.textContent = json.mensagem + ' Recarregando...';
      setTimeout(() => window.location.reload(), 800);
    } else {
      status.style.color = '#DC2626';
      status.textContent = json.mensagem || 'Erro ao salvar artigo.';
    }
  } catch (err) {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Falha: ' + err.message;
  } finally {
    btn.disabled = false;
  }
});

async function excluirArtigo(id, titulo) {
  if (!confirm(`Deseja realmente excluir o artigo "${titulo}"?`)) return;
  const formData = new FormData();
  formData.append('acao', 'excluir');
  formData.append('id', id);

  try {
    const resp = await fetch('assets/php/salvar_artigo.php', { method: 'POST', body: formData });
    const json = await resp.json();
    if (json.sucesso) {
      const row = document.getElementById('row-' + id);
      if (row) row.remove();
    } else {
      alert(json.mensagem || 'Não foi possível excluir.');
    }
  } catch {
    alert('Erro de comunicação ao excluir artigo.');
  }
}
</script>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>