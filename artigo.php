<?php
session_start();
require_once 'assets/php/conexao.php';

$id = (int)($_GET['id'] ?? 0);
$isAdmin = !empty($_SESSION['admin_autenticado']) && $_SESSION['admin_autenticado'] === true;

// Se for admin logado, permite visualizar inclusive rascunhos para revisão
if ($isAdmin) {
    $stmt = $pdo->prepare("SELECT * FROM artigos WHERE id = :id LIMIT 1");
} else {
    $stmt = $pdo->prepare("SELECT * FROM artigos WHERE id = :id AND status = 'publicado' LIMIT 1");
}
$stmt->execute([':id' => $id]);
$artigo = $stmt->fetch();

if (!$artigo) {
    header('Location: artigos.php');
    exit;
}

// Busca até 3 outros artigos publicados para sugestão no final
$stmtRel = $pdo->prepare("
    SELECT id, titulo, categoria, data_publicacao, capa
    FROM artigos
    WHERE status = 'publicado' AND id != :id
    ORDER BY data_publicacao DESC, id DESC
    LIMIT 3
");
$stmtRel->execute([':id' => $id]);
$relacionados = $stmtRel->fetchAll() ?: [];

include 'assets/php/topo.php';
?>

<style>
  .artigo-leitura-container {
    max-width: 820px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 24px;
    padding: 36px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.06);
  }

  .artigo-leitura-capa {
    width: 100%;
    max-height: 420px;
    object-fit: cover;
    border-radius: 18px;
    margin: 22px 0 28px;
  }

  .artigo-leitura-conteudo {
    font-size: 1.06rem;
    line-height: 1.8;
    color: #1E293B;
  }

  .artigo-leitura-conteudo p { margin-bottom: 16px; }
  .artigo-leitura-conteudo h2,
  .artigo-leitura-conteudo h3,
  .artigo-leitura-conteudo h4 {
    color: #0F172A;
    margin: 26px 0 12px;
    line-height: 1.3;
  }
  .artigo-leitura-conteudo ul,
  .artigo-leitura-conteudo ol {
    padding-left: 26px;
    margin-bottom: 18px;
  }
  .artigo-leitura-conteudo li { margin-bottom: 6px; }
  .artigo-leitura-conteudo blockquote {
    border-left: 4px solid #EB8C28;
    background: #FFF7ED;
    padding: 14px 18px;
    border-radius: 0 12px 12px 0;
    color: #7C2D12;
    font-style: italic;
    margin: 20px 0;
  }
  .artigo-leitura-conteudo a {
    color: #2578D9;
    text-decoration: underline;
    font-weight: 600;
  }

  @media (max-width: 640px) {
    .artigo-leitura-container { padding: 22px 18px; }
  }
</style>

<main class="admin-page">
  <div class="container">

    <div style="max-width:820px; margin:0 auto 18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <a href="artigos.php" style="font-weight:700; color:#2578D9; font-size:0.95rem;">&larr; Voltar para todos os artigos</a>
      <?php if ($isAdmin): ?>
        <a href="editor-artigo.php" class="pill-btn pill-azul" style="padding:7px 16px; font-size:0.82rem;">Editar no Painel</a>
      <?php endif; ?>
    </div>

    <article class="artigo-leitura-container">
      <?php if ($artigo['status'] !== 'publicado'): ?>
        <div style="background:#FEF3C7; color:#92400E; padding:10px 14px; border-radius:10px; font-weight:700; font-size:0.85rem; margin-bottom:16px;">
          Modo Pré-visualização: Este artigo está salvo como RASCUNHO e ainda não aparece para visitantes.
        </div>
      <?php endif; ?>

      <span class="sobre-eyebrow"><?= htmlspecialchars($artigo['categoria']) ?></span>

      <h1 style="font-size:clamp(1.75rem, 3.2vw, 2.45rem); color:#0F172A; line-height:1.2; margin:8px 0 14px;">
        <?= htmlspecialchars($artigo['titulo']) ?>
      </h1>

      <?php if (!empty($artigo['resumo'])): ?>
        <p style="font-size:1.1rem; color:#475569; line-height:1.55; margin-bottom:16px;">
          <?= htmlspecialchars($artigo['resumo']) ?>
        </p>
      <?php endif; ?>

      <div style="display:flex; flex-wrap:wrap; gap:12px; align-items:center; font-size:0.88rem; color:#64748B; border-top:1px solid #F1F5F9; padding-top:12px;">
        <span>Publicado por <strong style="color:#1E293B;"><?= htmlspecialchars($artigo['autor']) ?></strong></span>
        <span>&bull;</span>
        <span><?= date('d/m/Y', strtotime($artigo['data_publicacao'])) ?></span>
      </div>

      <?php if (!empty($artigo['capa'])): ?>
        <img src="<?= htmlspecialchars($artigo['capa']) ?>"
             alt="<?= htmlspecialchars($artigo['capa_alt'] ?? $artigo['titulo']) ?>"
             class="artigo-leitura-capa">
      <?php endif; ?>

      <div class="artigo-leitura-conteudo">
        <?= $artigo['conteudo'] ?>
      </div>
    </article>

    <?php if (!empty($relacionados)): ?>
      <section style="max-width:820px; margin:42px auto 0;">
        <h2 style="font-size:1.3rem; color:#0F172A; margin-bottom:16px;">Leia também</h2>
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:18px;">
          <?php foreach ($relacionados as $rel): ?>
            <a href="artigo.php?id=<?= (int)$rel['id'] ?>"
               style="background:#FFFFFF; border:1px solid #E2E8F0; border-radius:16px; overflow:hidden; display:block; box-shadow:0 6px 18px rgba(15,23,42,0.04);">
              <img src="<?= htmlspecialchars($rel['capa']) ?>" alt="" style="width:100%; height:130px; object-fit:cover;">
              <div style="padding:14px;">
                <small style="color:#EB8C28; font-weight:700; text-transform:uppercase; font-size:0.72rem;">
                  <?= htmlspecialchars($rel['categoria']) ?>
                </small>
                <h3 style="font-size:0.98rem; color:#0F172A; margin:4px 0 6px; line-height:1.35;">
                  <?= htmlspecialchars($rel['titulo']) ?>
                </h3>
                <small style="color:#64748B;"><?= date('d/m/Y', strtotime($rel['data_publicacao'])) ?></small>
              </div>
            </a>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>