<!-- RODAPÉ -->
  <footer class="footer" id="contato">
    <div class="container">
      <div class="footer-top">
        <!-- Linha 1, Coluna 1: Logo -->
        <div class="footer-brand">
          <div class="logo-text-group">
            <img src="assets/img/logo_apbem_branca.svg" alt="Logo da Apbem" class="logo-img">
          </div>
        </div>

        <!-- Linha 1, Coluna 2: Instituição -->
        <div class="footer-col">
          <h4>Instituição</h4>
          <ul>
            <li><a href="index.php#sessoes">Sobre Nós</a></li>
            <li><a href="transparencia.php">Transparência</a></li>
            <li><a href="index.php#sessoes">Nossa Missão</a></li>
            <li><a href="index.php#contato">Contato</a></li>
          </ul>
        </div>

        <!-- Linha 1, Coluna 3: Eventos -->
        <div class="footer-col">
          <h4>Eventos</h4>
          <ul>
            <li><a href="eventos.php">Caravanas</a></li>
            <li><a href="eventos.php">Campanhas</a></li>
            <li><a href="index.php#doar" onclick="abrirModalDoacao(event)">Voluntariado</a></li>
          </ul>
        </div>

        <!-- Linha 2, Coluna 1: Dados Institucionais e CNPJ -->
        <div class="footer-cnpj">
          Associação Paraibana de Esclerose Múltipla<br>
          CNPJ: 05.592.284/0001-76<br>
          Rua Estudante Marizete da Silva Nascimento, 151<br>
          Mangabeira VII, João Pessoa, Paraíba
        </div>

        <!-- Linha 2, Colunas 2 e 3: Logos dos Patrocinadores -->
        <div class="footer-sponsors">
          <a href="https://www.sigmaaldrich.com/BR/pt" target="_blank" rel="noopener noreferrer" class="sponsor-slot">
            <img src="assets/img/patrocinador-merck.png" alt="Merck">
          </a>
          <a href="https://www.roche.com.br/" target="_blank" rel="noopener noreferrer" class="sponsor-slot">
            <img src="assets/img/patrocinador-roche.png" alt="Roche">
          </a>
          <!-- Para incluir mais patrocinadores (até 4), duplique o bloco <a class="sponsor-slot">...</a> acima -->
        </div>
      </div>

  <div class="footer-bottom">
        <p>2026 &copy; Apbem | Desenvolvido com Amor</p>
        <div class="footer-legal">
          <a href="termos-de-uso.php">Termos de Uso</a>
          <a href="politica-de-privacidade.php">Política de Privacidade</a>
        </div>
      </div>
    </div>
  </footer>

  <!-- SCRIPTS OBRIGATÓRIOS -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
  <script src="assets/js/funcoes.js" defer></script>
  <script src="assets/data/calendario.js?v=<?php echo time(); ?>"></script>
  <script src="assets/js/exportajpg.js" defer></script>

  <?php if (basename($_SERVER['PHP_SELF']) === 'admin-calendario.php'): ?>
    <script src="assets/js/gerarcalendario.js?v=2" defer></script>
  <?php else: ?>
    <script src="assets/js/calendario.js" defer></script>
  <?php endif; ?>
  
</body>
</html>