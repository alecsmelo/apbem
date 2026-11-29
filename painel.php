<?php
session_start();

if (empty($_SESSION['admin_autenticado']) || $_SESSION['admin_autenticado'] !== true) {
    header('Location: login.php');
    exit;
}

include 'assets/php/topo.php';
?>

<style>
  .painel-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 20px;
    margin-top: 24px;
  }

  .painel-card {
    background: #ffffff;
    border-radius: 16px;
    padding: 24px;
    border: 1px solid #e2e8f0;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.04);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .painel-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
  }

  .painel-card-tag {
    display: inline-block;
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    color: #EB8C28;
    margin-bottom: 8px;
  }

  .painel-card h2 {
    font-size: 1.25rem;
    color: #1e293b;
    margin: 0 0 8px;
  }

  .painel-card p {
    font-size: 0.92rem;
    color: #475569;
    line-height: 1.5;
    margin: 0 0 20px;
  }

  .painel-card .pill-btn {
    text-align: center;
    display: block;
  }
</style>

<main class="admin-page">
  <div class="container">

    <div class="admin-header-bar">
      <div>
        <span class="hero-eyebrow">Área Administrativa</span>
        <h1 class="admin-page-title">Painel de Controle APBEM</h1>
        <p class="admin-subtitle">
          Olá, <strong><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Administrador') ?></strong>. Selecione abaixo qual módulo deseja gerenciar.
        </p>
      </div>

      <button type="button" class="btn-admin-sair" onclick="window.location.href='assets/php/logout.php'">
        Sair
      </button>
    </div>

    <section class="painel-grid" aria-label="Módulos administrativos">

      <!-- 1. Calendário -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Medicações</span>
          <h2>Calendário Mensal</h2>
          <p>Gerencie as datas de dispensação de medicamentos, horários, banners mensais e avisos do CREM.</p>
        </div>
        <a href="admin-calendario.php" class="pill-btn pill-azul">Acessar Calendário</a>
      </article>

      <!-- 2. E-mail -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Comunicação</span>
          <h2>E-mail Institucional</h2>
          <p>Acesse a caixa de entrada institucional ou envie comunicados e respostas para associados e parceiros.</p>
        </div>
        <a href="admin-email.php" class="pill-btn pill-azul">Abrir E-mail</a>
      </article>

      <!-- 3. Editor de Artigo -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Conteúdo &amp; Blog</span>
          <h2>Editor de Artigos</h2>
          <p>Crie, edite ou publique matérias informativas, notícias e orientações sobre Esclerose Múltipla.</p>
        </div>
        <a href="editor-artigo.php" class="pill-btn pill-laranja">Gerenciar Artigos</a>
      </article>

      <!-- 4. Editor de Evento -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Agenda</span>
          <h2>Editor de Eventos</h2>
          <p>Atualize ações como a Caravana E.M., campanhas de conscientização, datas, locais e imagens.</p>
        </div>
        <a href="editor-evento.php" class="pill-btn pill-laranja">Gerenciar Eventos</a>
      </article>

      <!-- 5. Editor de Index -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Página Inicial</span>
          <h2>Editor da Home (Index)</h2>
          <p>Altere textos de destaque, números de impacto, foto principal e o card de evento em destaque na capa.</p>
        </div>
        <a href="editor-index.php" class="pill-btn pill-azul">Editar Página Inicial</a>
      </article>

      <!-- 6. Editor de Transparência -->
      <article class="painel-card">
        <div>
          <span class="painel-card-tag">Transparência</span>
          <h2>Editor de Transparência</h2>
          <p>Adicione e gerencie informações de transparência da instituição.</p>
        </div>
        <a href="editor-transparencia.php" class="pill-btn pill-azul">Editar Transparência</a>
      </article>

    </section>

  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>