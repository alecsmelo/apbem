async function exportarCalendarioJpg() {
  const btn = document.getElementById('btnExportarJpg');
  const statusEl = document.getElementById('statusSalvamento');
  const textoOriginal = btn ? btn.textContent : 'Baixar JPG';

  const mostrarAviso = (msg, cor) => {
    if (statusEl) {
      statusEl.textContent = msg;
      statusEl.style.color = cor;
      statusEl.style.display = 'block';
    } else {
      console.log(msg);
    }
  };

if (typeof html2canvas === 'undefined') {
    mostrarAviso('Carregando biblioteca de imagem, aguarde...', '#0369A1');
    try {
      await new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = 'https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js';
        script.onload = resolve;
        script.onerror = reject;
        document.head.appendChild(script);
      });
    } catch (e) {
      mostrarAviso('Não foi possível carregar a biblioteca html2canvas. Verifique sua conexão.', '#DC2626');
      return;
    }
  }

  try {
    if (btn) {
      btn.disabled = true;
      btn.textContent = 'Gerando JPG...';
    }
    mostrarAviso('Gerando imagem do calendário, aguarde...', '#0369A1');

    const dados = montarObjetoCalendario();
    const nomesMeses = [
      'JANEIRO', 'FEVEREIRO', 'MARÇO', 'ABRIL', 'MAIO', 'JUNHO',
      'JULHO', 'AGOSTO', 'SETEMBRO', 'OUTUBRO', 'NOVEMBRO', 'DEZEMBRO'
    ];
    const diasSemanaCurto = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];

    const primeiroDiaSemana = new Date(dados.ano, dados.mes - 1, 1).getDay();
    const totalDiasMes = new Date(dados.ano, dados.mes, 0).getDate();
    let gridHtml = '';

    for (let i = 0; i < primeiroDiaSemana; i++) {
      gridHtml += `<div class="cal-day is-empty"></div>`;
    }

    for (let dia = 1; dia <= totalDiasMes; dia++) {
      const diaSemana = new Date(dados.ano, dados.mes - 1, dia).getDay();
      const isWeekend = diaSemana === 0 || diaSemana === 6;
      const registro = dados.dias[String(dia)];

      let classes = 'cal-day';
      if (isWeekend) classes += ' is-weekend';
      if (registro && registro.tipo === 'aviso') classes += ' is-aviso';

      const numFormatado = String(dia).padStart(2, '0');
      let itensHtml = '';

      if (registro && Array.isArray(registro.itens) && registro.itens.length > 0) {
        itensHtml += `<ul class="cal-day-items">`;
        registro.itens.forEach(item => {
          itensHtml += `<li>${item}</li>`;
        });
        itensHtml += `</ul>`;
      }

      gridHtml += `
        <article class="${classes}">
          <div class="cal-day-num">${numFormatado} <small style="font-size:0.7rem; font-weight:600; opacity:0.65;">(${diasSemanaCurto[diaSemana]})</small></div>
          ${itensHtml}
        </article>
      `;
    }

    const temBanner = dados.bannerCampanha && dados.bannerCampanha.trim() !== '';
    const bannerHtml = temBanner
      ? `<div class="cal-banner-wrapper" style="display:block; margin-bottom:20px;">
           <img id="tempRenderBannerImg" src="${dados.bannerCampanha}" alt="${dados.bannerAlt || ''}" style="width:100%; display:block;">
         </div>`
      : '';

    const wrapper = document.createElement('div');
    wrapper.className = 'calendario-page';
    wrapper.style.position = 'fixed';
    wrapper.style.left = '-99999px';
    wrapper.style.top = '0';
    wrapper.style.width = '1140px';
    wrapper.style.padding = '24px';
    wrapper.style.backgroundColor = '#f8fafc';
    wrapper.style.zIndex = '-1';

    wrapper.innerHTML = `
      ${bannerHtml}
      <section class="cal-board">
        <header class="cal-board-header">
          <div class="cal-board-label">
            <span>CALENDÁRIO</span>
            <strong>MEDICAÇÕES</strong>
          </div>
          <div class="cal-board-mes">
            <h2>${nomesMeses[dados.mes - 1]} ${dados.ano}</h2>
          </div>
        </header>

        <div class="cal-weekdays">
          <div class="cal-weekday is-weekend">DOMINGO</div>
          <div class="cal-weekday">SEGUNDA</div>
          <div class="cal-weekday">TERÇA</div>
          <div class="cal-weekday">QUARTA</div>
          <div class="cal-weekday">QUINTA</div>
          <div class="cal-weekday">SEXTA</div>
          <div class="cal-weekday is-weekend">SÁBADO</div>
        </div>

        <div class="cal-grid">${gridHtml}</div>

        <footer class="cal-board-footer">
          <div class="cal-info-box">
            <strong>HORÁRIO DE DISPENSAÇÃO</strong>
            <span>${dados.horarioDispensacao || '08h às 11:15h'}</span>
          </div>
          <div class="cal-info-box">
            <strong>ATENÇÃO</strong>
            <span>NÃO HAVERÁ DISPENSAÇÃO NOS DIAS EM VERMELHO OU FINAIS DE SEMANA</span>
          </div>
          <div class="cal-info-box cal-info-destaque">
            <span>${dados.observacaoExtra || ''}</span>
          </div>
        </footer>
      </section>
    `;

    document.body.appendChild(wrapper);

    const imgBanner = wrapper.querySelector('#tempRenderBannerImg');
    if (imgBanner) {
      await new Promise((resolve) => {
        if (imgBanner.complete) return resolve();
        imgBanner.onload = resolve;
        imgBanner.onerror = () => {
          imgBanner.parentElement.style.display = 'none';
          resolve();
        };
      });
    }

    await new Promise(r => setTimeout(r, 150));

    const canvas = await html2canvas(wrapper, {
      scale: 2,
      useCORS: true,
      backgroundColor: '#ffffff',
      logging: false
    });

    const dataUrl = canvas.toDataURL('image/jpeg', 0.95);
    const link = document.createElement('a');
    const mesFormatado = String(dados.mes).padStart(2, '0');
    link.download = `calendario-medicacoes-${mesFormatado}-${dados.ano}.jpg`;
    link.href = dataUrl;
    document.body.appendChild(link);
    link.click();

    document.body.removeChild(link);
    document.body.removeChild(wrapper);

    mostrarAviso(`Imagem JPG (calendario-medicacoes-${mesFormatado}-${dados.ano}.jpg) gerada com sucesso!`, '#16A34A');
  } catch (erro) {
    console.error('Erro ao gerar JPG do calendário:', erro);
    mostrarAviso('Ocorreu um erro ao gerar a imagem JPG.', '#DC2626');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.textContent = textoOriginal;
    }
  }
}