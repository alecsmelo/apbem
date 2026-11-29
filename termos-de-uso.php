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

  .legal-alerta-saude {
    background: #FFF7ED;
    border-left: 4px solid #EB8C28;
    padding: 16px 20px;
    border-radius: 0 14px 14px 0;
    margin: 20px 0;
    color: #7C2D12;
    font-size: 0.95rem;
  }

  @media (max-width: 640px) {
    .legal-doc-container { padding: 24px 18px; }
  }
</style>

<main class="admin-page">
  <div class="container">
    <article class="legal-doc-container">
      <span class="sobre-eyebrow">Documentos Institucionais</span>
      <h1>Termos de Uso do Portal APBEM</h1>
      <p style="color:#64748B; font-size:0.9rem;">
        <strong>Última atualização:</strong> Novembro de 2026 &bull;
        <strong>Entidade:</strong> Associação Paraibana de Esclerose Múltipla (APBEM) — CNPJ: 05.592.284/0001-76
      </p>

      <p>
        Bem-vindo ao portal oficial da <strong>Associação Paraibana de Esclerose Múltipla (APBEM)</strong>, acessível pelo endereço <strong>apbem.org.br</strong>. Ao navegar, consultar conteúdos ou realizar doações por meio deste site, o usuário concorda integralmente com as condições estabelecidas nestes Termos de Uso.
      </p>

      <h2>1. Finalidade do Portal</h2>
      <p>
        O portal da APBEM tem caráter estritamente institucional, educativo, informativo e de prestação de contas, destinando-se a:
      </p>
      <ul>
        <li>Divulgar informações sobre a Esclerose Múltipla, direitos dos pacientes e qualidade de vida;</li>
        <li>Apresentar o calendário informativo de dispensação de medicamentos e orientações sobre fluxos do SUS/CREM-PB;</li>
        <li>Publicar eventos, campanhas de conscientização, notícias e documentos do Portal da Transparência;</li>
        <li>Disponibilizar canais oficiais de contato, voluntariado e recebimento de doações voluntárias.</li>
      </ul>

      <h2>2. Isenção de Responsabilidade Médica</h2>
      <div class="legal-alerta-saude">
        <strong>Aviso Importante:</strong> Os artigos, notícias, calendários e materiais publicados neste portal têm finalidade exclusivamente informativa e de apoio social. Nenhuma informação disponibilizada substitui consulta, diagnóstico, prescrição ou acompanhamento realizado por médico neurologista ou equipe multiprofissional de saúde.
      </div>

      <h2>3. Doações Voluntárias</h2>
      <p>
        As contribuições financeiras realizadas por meio da chave Pix ou canais indicados no portal são voluntárias e destinadas integralmente à manutenção das atividades assistenciais, administrativas e institucionais da APBEM, conforme previsto em seu Estatuto Social e demonstrado no Portal da Transparência.
      </p>

      <h2>4. Propriedade Intelectual e Uso de Conteúdo</h2>
      <p>
        Os textos institucionais, logotipos, identidade visual, fotografias de eventos e documentos produzidos pela APBEM são protegidos pela legislação de direitos autorais. É permitida a reprodução parcial de conteúdos informativos para fins educativos ou jornalísticos, desde que citada expressamente a fonte (<strong>APBEM — apbem.org.br</strong>) e preservada a integridade da informação.
      </p>

      <h2>5. Links para Sites de Terceiros</h2>
      <p>
        Este portal pode conter links para páginas externas (como órgãos públicos, conselhos de classe, parceiros institucionalmente apoiadores ou ferramentas de webmail). A APBEM não se responsabiliza pelas políticas de privacidade, disponibilidade ou conteúdos publicados em domínios de terceiros.
      </p>

      <h2>6. Acesso à Área Administrativa</h2>
      <p>
        O acesso ao painel administrativo do site é restrito exclusivamente aos colaboradores e diretores autorizados da APBEM mediante credenciais individuais. Qualquer tentativa de acesso não autorizado ou alteração indevida de dados será objeto das medidas legais cabíveis.
      </p>

      <h2>7. Alterações e Foro</h2>
      <p>
        A APBEM reserva-se o direito de atualizar estes Termos de Uso a qualquer momento para refletir melhorias no portal ou adequações legais. Fica eleito o foro da Comarca de <strong>João Pessoa, Estado da Paraíba</strong>, para dirimir quaisquer dúvidas oriundas deste instrumento.
      </p>
    </article>
  </div>
</main>

<?php
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>