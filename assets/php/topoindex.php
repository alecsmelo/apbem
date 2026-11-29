<?php
if (empty($toposIndex)) {
    $toposIndex = [[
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
    ]];
}
$temCarrossel = count($toposIndex) > 1;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Apbem — Associação Paraibana de Esclerose Múltipla</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/estilo.css">
  <link rel="stylesheet" href="assets/css/calendario.css">
  <link rel="stylesheet" href="assets/css/estiloadmincalendario.css">
  <link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
  <style>
    .hero-carousel-wrapper { position: relative; }
    .hero-slide { display: none; animation: fadeHero 0.45s ease; }
    .hero-slide.active { display: block; }
    @keyframes fadeHero { from { opacity: 0.35; } to { opacity: 1; } }

    .hero-carousel-controls {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 14px;
      margin-top: 28px;
    }
    .hero-carousel-btn {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      border: 2px solid #EB8C28;
      background: #FFFFFF;
      color: #EB8C28;
      font-weight: 800;
      font-size: 1.1rem;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: all 0.2s ease;
    }
    .hero-carousel-btn:hover { background: #EB8C28; color: #FFFFFF; }
    .hero-carousel-dots { display: flex; gap: 8px; }
    .hero-dot {
      width: 11px;
      height: 11px;
      border-radius: 50%;
      border: none;
      background: rgba(235, 140, 40, 0.35);
      cursor: pointer;
      transition: all 0.2s ease;
    }
    .hero-dot.active { background: #EB8C28; transform: scale(1.2); }
  </style>
</head>
<body>

  <!-- BLOCO SUPERIOR COM DEGRADÊ -->
  <div class="top-wrapper">
    <!-- Cabeçalho -->
    <header class="header">
      <div class="container header-inner">
        <a href="index.php" class="logo" aria-label="Página inicial Apbem">
          <div class="logo-group">
            <img src="assets/img/logo_apbem.svg" alt="Logo da Apbem" class="logo-img">
          </div>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Abrir menu" aria-expanded="false">&#9776;</button>

        <div class="nav-actions" id="navActions">
          <nav>
            <ul class="nav-list">
              <li><a href="index.php">Início</a></li>
              <li><a href="index.php#sessoes">Quem Somos</a></li>
              <li><a href="index.php#eventos">Eventos</a></li>
              <li><a href="calendario.php">Calendário</a></li>
              <li><a href="index.php#contato">Contato</a></li>
              <li><a href="transparencia.php">Transparência</a></li>
              <li><a href="login.php">Entrar</a></li>
            </ul>
          </nav>
          <a class="btn-doar" onclick="abrirModalDoacao(event)">DOAR</a>
        </div>
      </div>
    </header>

    <!-- Jumbotron / Hero (Carrossel quando > 1) -->
    <section class="hero" id="inicio">
      <div class="container hero-carousel-wrapper">
        <?php foreach ($toposIndex as $idx => $slide): ?>
          <?php
            $urlLaranja = trim($topoUrlL = ($slide['hero_btn_laranja_url'] ?? '#doar'));
            $isPixLaranja = ($urlLaranja === '#doar' || $urlLaranja === '');
            $urlAzul = trim($slide['hero_btn_azul_url'] ?? '#sessoes');
            $isPixAzul = ($urlAzul === '#doar');
          ?>
          <div class="hero-slide <?= $idx === 0 ? 'active' : '' ?>" data-slide="<?= $idx ?>">
            <div class="hero-grid">
              <!-- Coluna Esquerda -->
              <div class="hero-left">
                <?php if (!empty($slide['hero_eyebrow'])): ?>
                  <span class="hero-eyebrow"><?= htmlspecialchars($slide['hero_eyebrow']) ?></span>
                <?php endif; ?>

                <h1 class="hero-title"><?= nl2br(htmlspecialchars($slide['hero_titulo'] ?? '')) ?></h1>

                <p class="hero-text"><?= nl2br(htmlspecialchars($slide['hero_texto'] ?? '')) ?></p>

                <?php if (!empty($slide['hero_btn_laranja']) || !empty($slide['hero_btn_azul'])): ?>
                  <div class="hero-buttons">
                    <?php if (!empty($slide['hero_btn_laranja'])): ?>
                      <a href="<?= htmlspecialchars($isPixLaranja ? '#doar' : $urlLaranja) ?>"
                         class="pill-btn pill-laranja"
                         <?= $isPixLaranja ? 'onclick="abrirModalDoacao(event)"' : '' ?>>
                        <?= htmlspecialchars($slide['hero_btn_laranja']) ?>
                      </a>
                    <?php endif; ?>

                    <?php if (!empty($slide['hero_btn_azul'])): ?>
                      <a href="<?= htmlspecialchars($urlAzul) ?>"
                         class="pill-btn pill-azul"
                         <?= $isPixAzul ? 'onclick="abrirModalDoacao(event)"' : '' ?>>
                        <?= htmlspecialchars($slide['hero_btn_azul']) ?>
                      </a>
                    <?php endif; ?>
                  </div>
                <?php endif; ?>

                <?php if (!empty($slide['social_numero']) || !empty($slide['social_texto'])): ?>
                  <div class="social-proof">
                    <div class="avatar-stack">
                      <img src="assets/img/avatar1.jpg" alt="Membro Apbem 1">
                      <img src="assets/img/avatar2.jpg" alt="Membro Apbem 2">
                      <img src="assets/img/avatar3.jpg" alt="Membro Apbem 3">
                    </div>
                    <div class="social-proof-text">
                      <strong><?= htmlspecialchars($slide['social_numero'] ?? '') ?></strong>
                      <span><?= htmlspecialchars($slide['social_texto'] ?? '') ?></span>
                    </div>
                  </div>
                <?php endif; ?>
              </div>

              <!-- Coluna Direita -->
              <div class="hero-right">
                <img src="<?= htmlspecialchars($slide['hero_foto'] ?? 'assets/img/foto_hero.png') ?>"
                     alt="<?= htmlspecialchars($slide['hero_foto_alt'] ?? '') ?>"
                     class="hero-photo">

                <?php if (!empty($slide['evento_titulo']) || !empty($slide['evento_subtitulo'])): ?>
                  <?php $linkCard = trim($slide['evento_url'] ?? ''); ?>
                  <?php if ($linkCard !== ''): ?><a href="<?= htmlspecialchars($linkCard) ?>" style="display:block; color:inherit;"><?php endif; ?>
                  <article class="blue-event-card" id="eventos">
                    <img src="<?= htmlspecialchars($slide['evento_foto'] ?? 'assets/img/caravana-em.png') ?>"
                         alt="<?= htmlspecialchars($slide['evento_foto_alt'] ?? '') ?>">
                    <div>
                      <h3><?= htmlspecialchars($slide['evento_titulo'] ?? '') ?></h3>
                      <p><?= htmlspecialchars($slide['evento_subtitulo'] ?? '') ?></p>
                    </div>
                  </article>
                  <?php if ($linkCard !== ''): ?></a><?php endif; ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>

        <?php if ($temCarrossel): ?>
          <div class="hero-carousel-controls" aria-label="Controles do carrossel">
            <button type="button" class="hero-carousel-btn" onclick="mudarSlideHero(-1)" aria-label="Slide anterior">&lsaquo;</button>
            <div class="hero-carousel-dots">
              <?php foreach ($toposIndex as $dIdx => $_): ?>
                <button type="button" class="hero-dot <?= $dIdx === 0 ? 'active' : '' ?>" onclick="irParaSlideHero(<?= $dIdx ?>)" aria-label="Ir para slide <?= $dIdx + 1 ?>"></button>
              <?php endforeach; ?>
            </div>
            <button type="button" class="hero-carousel-btn" onclick="mudarSlideHero(1)" aria-label="Próximo slide">&rsaquo;</button>
          </div>

          <script>
            (function() {
              let slideAtual = 0;
              const slides = document.querySelectorAll('.hero-slide');
              const dots = document.querySelectorAll('.hero-dot');
              if (slides.length <= 1) return;

              window.irParaSlideHero = function(n) {
                slides[slideAtual].classList.remove('active');
                if (dots[slideAtual]) dots[slideAtual].classList.remove('active');
                slideAtual = (n + slides.length) % slides.length;
                slides[slideAtual].classList.add('active');
                if (dots[slideAtual]) dots[slideAtual].classList.add('active');
              };

              window.mudarSlideHero = function(delta) {
                irParaSlideHero(slideAtual + delta);
              };

              setInterval(() => mudarSlideHero(1), 7000);
            })();
          </script>
        <?php endif; ?>
      </div>
    </section>
  </div>