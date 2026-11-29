<?php
include 'assets/php/topo.php';
?>

<style>
  .legal-doc-container {
    max-width: 860px;
    margin: 0 auto;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 24px;
    padding: 40px;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.05);
    color: #1E293B;
    line-height: 1.75;
  }

  .legal-doc-container h1 {
    font-size: clamp(1.8rem, 3vw, 2.3rem);
    color: #0F172A;
    margin: 8px 0 6px;
  }

  .legal-doc-container h2 {
    font-size: 1.25rem;
    color: #2578D9;
    margin: 28px 0 10px;
    border-bottom: 1px solid #F1F5F9;
    padding-bottom: 6px;
  }

  .legal-doc-container p {
    margin-bottom: 14px;
    font-size: 0.98rem;
  }

  .legal-doc-container ul {
    padding-left: 24px;
    margin-bottom: 16px;
  }

  .legal-doc-container li {
    margin-bottom: 6px;
    font-size: 0.96rem;
  }

  .lgpd-card-controlador {
    background: #F8FAFC;
    border: 1px solid #CBD5E1;
    border-left: 4px solid #2578D9;
    border-radius: 14px;
    padding: 18px 20px;
    margin: 20px 0;
    font-size: 0.94rem;
  }

  @media (max-width: 640px) {
    .legal-doc-container { padding: 24px 18px; }
  }
</style>

<main class="admin-page">
  <div class="container">
    <article class="legal-doc-container">
      <span class="sobre-eyebrow">Conformidade LGPD &bull; Lei nº 13.709/2018</span>
      <h1>Política de Privacidade e Proteção de Dados</h1>
      <p style="color:#64748B; font-size:0.9rem;">
        <strong>Última atualização:</strong> Novembro de 2026 &bull;
        <strong>Versão:</strong> 1.0
      </p>

      <p>
        A <strong>Associação Paraibana de Esclerose Múltipla (APBEM)</strong> reafirma seu compromisso com a transparência, a ética e a proteção dos dados pessoais de associados, pacientes, familiares, doadores, voluntários e visitantes de seu portal (<strong>apbem.org.br</strong>), em estrita observância à <strong>Lei Geral de Proteção de Dados Pessoais (Lei nº 13.709/2018 — LGPD)</strong>.
      </p>

      <div class="lgpd-card-controlador">
        <strong>Controladora dos Dados:</strong> Associação Paraibana de Esclerose Múltipla (APBEM)<br>
        <strong>CNPJ:</strong> 05.592.284/0001-76<br>
        <strong>Endereço:</strong> Rua Estudante Marizete da Silva Nascimento, 151, Mangabeira VII, João Pessoa — PB<br>
        <strong>Canal de Atendimento ao Titular (Encarregado / DPO):</strong> contato@apbem.org.br
      </div>

      <h2>1. Dados Coletados no Portal</h2>
      <p>
        O portal público da APBEM foi projetado sob o princípio da <strong>minimização de dados</strong>. A navegação pelas páginas informativas, calendário, eventos, artigos e documentos de transparência ocorre sem exigência de cadastro prévio. Eventuais dados pessoais somente são tratados nas seguintes hipóteses:
      </p>
      <ul>
        <li><strong>Doações via Pix:</strong> Ao realizar uma transferência Pix, a instituição financeira processadora transmite à conta da APBEM apenas os dados básicos de identificação da transação (nome do pagador, CPF/CNPJ parcialmente mascarado, data, hora e valor) para fins de conciliação contábil e prestação de contas;</li>
        <li><strong>Contato Voluntário:</strong> Caso o titular entre em contato pelos canais oficiais (e-mail ou telefone/WhatsApp institucional) para solicitar acolhimento, associação ou voluntariado, os dados informados serão utilizados exclusivamente para responder à solicitação;</li>
        <li><strong>Registros Técnicos de Segurança:</strong> Logs padrão de servidor web (endereço IP, data/hora de acesso e navegador) mantidos temporariamente para prevenção contra ataques cibernéticos e garantia de estabilidade do serviço;</li>
        <li><strong>Área Administrativa:</strong> Dados de autenticação (usuário e hash criptográfico de senha) dos administradores autorizados a gerenciar o conteúdo do site.</li>
      </ul>

      <h2>2. Tratamento de Dados Sensíveis (Saúde)</h2>
      <p>
        Considerando a natureza institucional da APBEM, informações relacionadas à condição de saúde (diagnóstico de Esclerose Múltipla) são classificadas pela LGPD como <strong>dados pessoais sensíveis</strong> (art. 5º, II). O portal web <strong>não coleta nem armazena prontuários ou diagnósticos médicos de visitantes</strong>. Qualquer dado de saúde compartilhado voluntariamente por associados no atendimento presencial ou associativo é protegido por sigilo e tratado mediante consentimento específico ou para tutela da saúde e defesa de direitos, nos termos do art. 11 da LGPD.
      </p>

      <h2>3. Cookies e Tecnologias de Rastreamento</h2>
      <p>
        Este portal utiliza exclusivamente <strong>cookies estritamente necessários (de sessão PHP)</strong> para manter a segurança da navegação e a autenticação na área administrativa. <strong>Não utilizamos cookies de publicidade comportamental, venda de dados ou rastreamento comercial de terceiros.</strong>
      </p>

      <h2>4. Bases Legais e Compartilhamento de Dados</h2>
      <p>
        O tratamento de dados pela APBEM fundamenta-se nas hipóteses legais previstas nos artigos 7º e 11 da LGPD, especialmente: cumprimento de obrigação legal ou regulatória (contabilidade e prestação de contas do Terceiro Setor), execução de procedimentos preliminares a pedido do titular e consentimento.
      </p>
      <p>
        A APBEM <strong>não comercializa, aluga ou cede</strong> dados pessoais a terceiros, limitando eventual compartilhamento apenas a instituições financeiras (processamento de doações), contabilidade institucional e órgãos públicos quando exigido por lei.
      </p>

      <h2>5. Armazenamento e Segurança da Informação</h2>
      <p>
        Os dados e arquivos do portal são armazenados em servidores com controle de acesso restrito, comunicação criptografada via protocolo <strong>HTTPS/TLS</strong>, senhas armazenadas com algoritmos de hash seguro e rotinas periódicas de cópia de segurança (backup).
      </p>

      <h2>6. Direitos dos Titulares de Dados (Art. 18 da LGPD)</h2>
      <p>
        A qualquer momento, o titular de dados pessoais pode solicitar à APBEM, de forma gratuita:
      </p>
      <ul>
        <li>Confirmação da existência de tratamento e acesso aos seus dados;</li>
        <li>Correção de dados incompletos, inexatos ou desatualizados;</li>
        <li>Anonimização, bloqueio ou eliminação de dados desnecessários ou excessivos;</li>
        <li>Revogação do consentimento anteriormente concedido, quando aplicável;</li>
        <li>Informações sobre entidades públicas ou privadas com as quais houve eventual compartilhamento.</li>
      </ul>
      <p>
        Para exercer seus direitos, envie sua solicitação para o e-mail oficial <strong>contato@apbem.org.br</strong> ou procure a sede da APBEM em João Pessoa — PB.
      </p>
    </article>
  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>