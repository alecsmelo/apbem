<?php if (!empty($sessoesIndex)): ?>
  <!-- SESSÕES DA PÁGINA INICIAL -->
  <main id="sessoes">
    <?php foreach ($sessoesIndex as $idx => $sessao): ?>
      <?php
        $imagemDireita = (($sessao['posicao_imagem'] ?? 'esquerda') === 'direita');
        $fundoAlternado = ($idx % 2 === 1);
      ?>
      <section class="sobre-section" style="<?= $fundoAlternado ? 'background-color:#F8FAFC;' : '' ?>">
        <div class="container sobre-grid">
          <?php if (!$imagemDireita): ?>
            <div>
              <img src="<?= htmlspecialchars($sessao['foto'] ?? 'assets/img/sobre-apbem.jpg') ?>"
                   alt="<?= htmlspecialchars($sessao['foto_alt'] ?? '') ?>"
                   class="sobre-photo">
            </div>
          <?php endif; ?>

          <div>
            <?php if (!empty($sessao['eyebrow'])): ?>
              <span class="sobre-eyebrow"><?= htmlspecialchars($sessao['eyebrow']) ?></span>
            <?php endif; ?>

            <h2 class="sobre-title"><?= htmlspecialchars($sessao['titulo'] ?? '') ?></h2>

            <p class="sobre-text"><?= nl2br(htmlspecialchars($sessao['texto'] ?? '')) ?></p>

            <?php if (!empty($sessao['btn_laranja']) || !empty($sessao['btn_azul'])): ?>
              <div class="sobre-buttons">
                <?php if (!empty($sessao['btn_laranja'])): ?>
                  <a href="<?= htmlspecialchars($sessao['btn_laranja_url'] ?: '#') ?>" class="pill-btn pill-laranja">
                    <?= htmlspecialchars($sessao['btn_laranja']) ?>
                  </a>
                <?php endif; ?>

                <?php if (!empty($sessao['btn_azul'])): ?>
                  <a href="<?= htmlspecialchars($sessao['btn_azul_url'] ?: '#') ?>" class="pill-btn pill-azul">
                    <?= htmlspecialchars($sessao['btn_azul']) ?>
                  </a>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>

          <?php if ($imagemDireita): ?>
            <div>
              <img src="<?= htmlspecialchars($sessao['foto'] ?? 'assets/img/sobre-apbem.jpg') ?>"
                   alt="<?= htmlspecialchars($sessao['foto_alt'] ?? '') ?>"
                   class="sobre-photo">
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </main>
<?php endif; ?>