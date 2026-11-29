<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

require_once 'assets/php/conexao.php';

$config = $pdo->query("SELECT * FROM site_transparencia_config WHERE id = 1 LIMIT 1")->fetch() ?: [
    'eyebrow'           => 'Prestação de Contas & Governança',
    'titulo_pagina'     => 'Portal da Transparência APBEM',
    'subtitulo_pagina'  => 'Acesso público aos documentos institucionais, estatuto social, atas de assembleia, balancetes financeiros, relatórios de atividades e certidões da Associação Paraibana de Esclerose Múltipla.',
    'razao_social'      => 'Associação Paraibana de Esclerose Múltipla — APBEM',
    'cnpj'              => '',
    'endereco'          => 'João Pessoa — Paraíba',
    'diretoria_resumo'  => '',
    'texto_compromisso' => '',
];

$documentos = $pdo->query("SELECT * FROM transparencia_documentos ORDER BY ano_referencia DESC, data_publicacao DESC, id DESC")->fetchAll() ?: [];

include 'assets/php/topo.php';
?>

<style>
  .doc-item-row {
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

  .doc-icone-badge {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #DBEAFE;
    color: #1D4ED8;
    font-weight: 800;
    font-size: 0.78rem;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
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
        <h1 class="admin-page-title">Editor de Transparência</h1>
        <p class="admin-subtitle">
          Gerencie os dados institucionais da APBEM e publique balancetes, estatutos, atas, relatórios e certidões.
        </p>
      </div>

      <div style="display:flex; gap:10px; align-items:center; flex-shrink:0;">
        <a href="painel.php" class="btn-admin-novo" style="text-decoration:none;">&larr; Voltar ao Painel</a>
        <a href="transparencia.php" target="_blank" class="pill-btn pill-azul">Ver Página Pública</a>
      </div>
    </div>

    <!-- =========================================================
         BLOCO 1: DADOS INSTITUCIONAIS DA PÁGINA DE TRANSPARÊNCIA
         ========================================================= -->
    <section class="admin-card">
      <h2 style="font-size:1.2rem; color:#0F172A; margin-bottom:16px; border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
        1. Informações Institucionais &amp; Cabeçalho da Página
      </h2>

      <form id="formConfigTransparencia">
        <div class="admin-row">
          <div class="admin-field">
            <label for="tr_eyebrow">Etiqueta Superior</label>
            <input type="text" id="tr_eyebrow" name="eyebrow" value="<?= htmlspecialchars($config['eyebrow']) ?>">
          </div>

          <div class="admin-field" style="grid-column: span 2;">
            <label for="tr_titulo_pagina">Título Principal da Página</label>
            <input type="text" id="tr_titulo_pagina" name="titulo_pagina" value="<?= htmlspecialchars($config['titulo_pagina']) ?>" required>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="tr_subtitulo_pagina">Texto Introdutório</label>
            <textarea id="tr_subtitulo_pagina" name="subtitulo_pagina" rows="2"><?= htmlspecialchars($config['subtitulo_pagina']) ?></textarea>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field" style="grid-column: span 2;">
            <label for="tr_razao_social">Razão Social da Entidade</label>
            <input type="text" id="tr_razao_social" name="razao_social" value="<?= htmlspecialchars($config['razao_social']) ?>">
          </div>

          <div class="admin-field">
            <label for="tr_cnpj">CNPJ</label>
            <input type="text" id="tr_cnpj" name="cnpj" value="<?= htmlspecialchars($config['cnpj'] ?? '') ?>" placeholder="00.000.000/0001-00">
          </div>

          <div class="admin-field">
            <label for="tr_endereco">Sede / Cidade-UF</label>
            <input type="text" id="tr_endereco" name="endereco" value="<?= htmlspecialchars($config['endereco'] ?? '') ?>">
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="tr_diretoria">Resumo da Diretoria / Governança</label>
            <textarea id="tr_diretoria" name="diretoria_resumo" rows="2"><?= htmlspecialchars($config['diretoria_resumo'] ?? '') ?></textarea>
          </div>

          <div class="admin-field">
            <label for="tr_compromisso">Nota de Compromisso e Aplicação de Recursos</label>
            <textarea id="tr_compromisso" name="texto_compromisso" rows="2"><?= htmlspecialchars($config['texto_compromisso'] ?? '') ?></textarea>
          </div>
        </div>

        <div class="admin-actions">
          <button type="submit" id="btnSalvarConfigTr" class="pill-btn pill-azul" style="border:none; cursor:pointer;">
            Salvar Dados Institucionais
          </button>
        </div>
        <p id="statusConfigTr" style="display:none; margin:12px 0 0; font-weight:700; font-size:0.9rem;"></p>
      </form>
    </section>

    <!-- =========================================================
         BLOCO 2: PUBLICAR / EDITAR DOCUMENTO OFICIAL
         ========================================================= -->
    <section class="admin-card">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:12px;">
        <h2 id="tituloFormDoc" style="font-size:1.2rem; color:#0F172A; margin:0;">
          2. Publicar Novo Documento
        </h2>
        <button type="button" class="btn-admin-novo" style="padding:8px 16px; font-size:0.85rem;" onclick="limparFormDoc()">
          + Limpar / Novo Documento
        </button>
      </div>

      <form id="formEditorDocumento" enctype="multipart/form-data">
        <input type="hidden" id="doc_id" name="id" value="">
        <input type="hidden" id="doc_arquivo_atual" name="arquivo_atual" value="">
        <input type="hidden" id="doc_tamanho_kb_atual" name="tamanho_kb_atual" value="0">

        <div class="admin-row">
          <div class="admin-field" style="grid-column: span 2;">
            <label for="doc_titulo">Título do Documento *</label>
            <input type="text" id="doc_titulo" name="titulo" placeholder="Ex: Balancete Financeiro Anual 2025" required>
          </div>

          <div class="admin-field">
            <label for="doc_categoria">Categoria</label>
            <select id="doc_categoria" name="categoria">
              <option value="Prestação de Contas">Prestação de Contas</option>
              <option value="Balancetes e Demonstrativos">Balancetes e Demonstrativos</option>
              <option value="Estatuto e Regimentos">Estatuto e Regimentos</option>
              <option value="Atas de Assembleia">Atas de Assembleia</option>
              <option value="Relatórios de Atividades">Relatórios de Atividades</option>
              <option value="Certidões e Utilidade Pública">Certidões e Utilidade Pública</option>
              <option value="Termos e Parcerias">Termos e Parcerias</option>
            </select>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="doc_ano">Ano de Referência *</label>
            <input type="number" id="doc_ano" name="ano_referencia" min="2000" max="2100" value="<?= date('Y') ?>" required>
          </div>

          <div class="admin-field">
            <label for="doc_data">Data de Publicação</label>
            <input type="date" id="doc_data" name="data_publicacao" value="<?= date('Y-m-d') ?>">
          </div>

          <div class="admin-field">
            <label for="doc_status">Status</label>
            <select id="doc_status" name="status">
              <option value="publicado" selected>Publicado (Visível no portal)</option>
              <option value="rascunho">Rascunho (Oculto)</option>
            </select>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="doc_descricao">Breve Descrição do Documento</label>
            <textarea id="doc_descricao" name="descricao" rows="2" placeholder="Resumo do conteúdo deste documento..."></textarea>
          </div>
        </div>

        <div class="admin-row">
          <div class="admin-field">
            <label for="documento_upload">Arquivo (PDF recomendado, ou JPG/PNG/WebP — máx. 15 MB) *</label>
            <input type="file" id="documento_upload" name="documento_upload" accept="application/pdf,image/jpeg,image/png,image/webp">
            <small id="doc_arquivo_info" style="display:block; margin-top:6px; color:#64748B;">Nenhum arquivo anexado ainda.</small>
          </div>
        </div>

        <div class="admin-actions">
          <button type="submit" id="btnSalvarDoc" class="btn-admin-salvar">
            Publicar Documento
          </button>
          <button type="button" class="btn-admin-novo" onclick="limparFormDoc()">
            Cancelar
          </button>
        </div>

        <p id="statusEditorDoc" style="display:none; margin:14px 0 0; font-weight:700; font-size:0.95rem;"></p>
      </form>
    </section>

    <!-- =========================================================
         BLOCO 3: DOCUMENTOS CADASTRADOS
         ========================================================= -->
    <section class="admin-card">
      <h2 style="font-size:1.2rem; color:#0F172A; margin-bottom:18px; border-bottom:1px solid #F1F5F9; padding-bottom:10px;">
        3. Documentos Publicados e Rascunhos (<?= count($documentos) ?>)
      </h2>

      <?php if (empty($documentos)): ?>
        <p style="text-align:center; color:#64748B; padding:24px; border:1px dashed #CBD5E1; border-radius:12px;">
          Nenhum documento cadastrado ainda.
        </p>
      <?php else: ?>
        <?php foreach ($documentos as $doc): ?>
          <?php
            $docId = (int)$doc['id'];
            $isPub = ($doc['status'] ?? '') === 'publicado';
            $ext = strtoupper(pathinfo($doc['arquivo'] ?? '', PATHINFO_EXTENSION) ?: 'PDF');
          ?>
          <article class="doc-item-row" id="doc-row-<?= $docId ?>">
            <div style="display:flex; align-items:center; gap:14px; flex:1; min-width:250px;">
              <div class="doc-icone-badge"><?= htmlspecialchars($ext) ?></div>
              <div>
                <div style="display:flex; gap:6px; flex-wrap:wrap; align-items:center; margin-bottom:4px;">
                  <span class="badge-status <?= $isPub ? 'badge-publicado' : 'badge-rascunho' ?>">
                    <?= $isPub ? 'Publicado' : 'Oculto' ?>
                  </span>
                  <small style="color:#64748B; font-weight:600;">
                    Ano <?= (int)$doc['ano_referencia'] ?> &bull; <?= htmlspecialchars($doc['categoria']) ?>
                    <?= !empty($doc['tamanho_kb']) ? ' &bull; ' . (int)$doc['tamanho_kb'] . ' KB' : '' ?>
                  </small>
                </div>
                <h3 style="font-size:1rem; color:#0F172A; margin:0 0 2px;"><?= htmlspecialchars($doc['titulo']) ?></h3>
                <?php if (!empty($doc['descricao'])): ?>
                  <small style="color:#475569;"><?= htmlspecialchars($doc['descricao']) ?></small>
                <?php endif; ?>
              </div>
            </div>

            <div style="display:flex; gap:8px; flex-wrap:wrap;">
              <a href="<?= htmlspecialchars($doc['arquivo']) ?>" target="_blank" class="btn-acao-mini" style="background:#E2E8F0; color:#334155;">
                Abrir
              </a>

              <button type="button" class="btn-acao-mini" style="background:#F1F5F9; color:#0F172A; border:1px solid #CBD5E1;"
                      onclick="alternarStatusDoc(<?= $docId ?>, '<?= $isPub ? 'rascunho' : 'publicado' ?>')">
                <?= $isPub ? 'Ocultar' : 'Publicar' ?>
              </button>

              <button type="button" class="btn-acao-mini" style="background:#DBEAFE; color:#1D4ED8;"
                      onclick='carregarDocParaEdicao(<?= json_encode($doc, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                Editar
              </button>

              <button type="button" class="btn-acao-mini" style="background:#FEE2E2; color:#DC2626;"
                      onclick="excluirDoc(<?= $docId ?>, '<?= htmlspecialchars($doc['titulo'], ENT_QUOTES) ?>')">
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
function carregarDocParaEdicao(doc) {
  document.getElementById('tituloFormDoc').textContent = 'Editando Documento #' + doc.id;
  document.getElementById('doc_id').value = doc.id || '';
  document.getElementById('doc_titulo').value = doc.titulo || '';
  document.getElementById('doc_categoria').value = doc.categoria || 'Prestação de Contas';
  document.getElementById('doc_ano').value = doc.ano_referencia || new Date().getFullYear();
  document.getElementById('doc_data').value = doc.data_publicacao || '';
  document.getElementById('doc_status').value = doc.status || 'publicado';
  document.getElementById('doc_descricao').value = doc.descricao || '';
  document.getElementById('doc_arquivo_atual').value = doc.arquivo || '';
  document.getElementById('doc_tamanho_kb_atual').value = doc.tamanho_kb || 0;
  document.getElementById('doc_arquivo_info').textContent = 'Arquivo atual: ' + (doc.arquivo || '') + ' (envie outro apenas se quiser substituir)';
  document.getElementById('btnSalvarDoc').textContent = 'Atualizar Documento';
  document.getElementById('formEditorDocumento').scrollIntoView({ behavior: 'smooth' });
}

function limparFormDoc() {
  document.getElementById('formEditorDocumento').reset();
  document.getElementById('tituloFormDoc').textContent = '2. Publicar Novo Documento';
  document.getElementById('doc_id').value = '';
  document.getElementById('doc_arquivo_atual').value = '';
  document.getElementById('doc_tamanho_kb_atual').value = '0';
  document.getElementById('doc_arquivo_info').textContent = 'Nenhum arquivo anexado ainda.';
  document.getElementById('btnSalvarDoc').textContent = 'Publicar Documento';
  document.getElementById('statusEditorDoc').style.display = 'none';
}

document.getElementById('formConfigTransparencia').addEventListener('submit', async function(e) {
  e.preventDefault();
  const status = document.getElementById('statusConfigTr');
  const formData = new FormData(this);
  formData.append('acao', 'salvar_config');

  try {
    const resp = await fetch('assets/php/salvar_transparencia.php', { method: 'POST', body: formData });
    const json = await resp.json();
    status.style.display = 'block';
    status.style.color = json.sucesso ? '#16A34A' : '#DC2626';
    status.textContent = json.mensagem;
  } catch {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Erro ao salvar dados institucionais.';
  }
});

document.getElementById('formEditorDocumento').addEventListener('submit', async function(e) {
  e.preventDefault();
  const btn = document.getElementById('btnSalvarDoc');
  const status = document.getElementById('statusEditorDoc');
  const formData = new FormData(this);
  formData.append('acao', 'salvar_documento');

  btn.disabled = true;
  btn.textContent = 'Enviando...';
  status.style.display = 'none';

  try {
    const resp = await fetch('assets/php/salvar_transparencia.php', { method: 'POST', body: formData });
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
      status.textContent = json.mensagem || 'Erro ao salvar documento.';
    }
  } catch (err) {
    status.style.display = 'block';
    status.style.color = '#DC2626';
    status.textContent = 'Falha: ' + err.message;
  } finally {
    btn.disabled = false;
  }
});

async function alternarStatusDoc(id, novoStatus) {
  const formData = new FormData();
  formData.append('acao', 'alternar_status');
  formData.append('id', id);
  formData.append('status', novoStatus);

  const resp = await fetch('assets/php/salvar_transparencia.php', { method: 'POST', body: formData });
  const json = await resp.json();
  if (json.sucesso) window.location.reload();
  else alert(json.mensagem || 'Erro ao alterar status.');
}

async function excluirDoc(id, titulo) {
  if (!confirm(`Excluir permanentemente o documento "${titulo}"?`)) return;
  const formData = new FormData();
  formData.append('acao', 'excluir_documento');
  formData.append('id', id);

  const resp = await fetch('assets/php/salvar_transparencia.php', { method: 'POST', body: formData });
  const json = await resp.json();
  if (json.sucesso) {
    const row = document.getElementById('doc-row-' + id);
    if (row) row.remove();
  } else {
    alert(json.mensagem || 'Erro ao excluir documento.');
  }
}
</script>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>