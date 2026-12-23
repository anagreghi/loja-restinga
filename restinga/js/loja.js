(() => {
  const $ = (s, r = document) => r.querySelector(s), $$ = (s, r = document) => [...r.querySelectorAll(s)];

  // menu e busca
  $$('[data-alterna]').forEach(b => b.addEventListener('click', () => {
    const alvo = document.getElementById(b.dataset.alterna);
    const aberta = alvo.classList.toggle('aberta');
    b.setAttribute('aria-expanded', aberta);
    if (aberta) $('input[type=search]', alvo)?.focus();
  }));

  // filtros começam fechados no celular
  const filtros = $('.filtros');
  if (filtros && matchMedia('(max-width:820px)').matches) filtros.open = false;

  // bolinhas de cor trocam a foto do cartão
  $$('.cartao').forEach(c => {
    const img = $('.foto img', c);
    if (!img) return;
    const original = img.src;
    $$('.cores a', c).forEach(a => {
      const ver = () => { img.removeAttribute('srcset'); img.src = a.dataset.foto; };
      a.addEventListener('mouseenter', ver);
      a.addEventListener('focus', ver);
    });
    c.addEventListener('mouseleave', () => { img.src = original; });
  });

  // tabela de medidas
  $$('[data-abre]').forEach(b => b.addEventListener('click', () => document.getElementById(b.dataset.abre).showModal()));
  $$('dialog').forEach(d => d.addEventListener('click', e => { if (e.target === d || e.target.closest('.fecha')) d.close(); }));

  // máscaras
  const mascara = (sel, f) => document.addEventListener('input', e => {
    if (e.target.matches?.(sel) && e.target.selectionStart === e.target.value.length) e.target.value = f(e.target.value.replace(/\D/g, ''));
  });
  mascara('#cep,#billing_postcode,#calc_shipping_postcode', v => v.slice(0, 8).replace(/^(\d{5})(\d)/, '$1-$2'));
  mascara('#billing_cpf', v => v.slice(0, 11).replace(/^(\d{3})(\d)/, '$1.$2').replace(/^(\d{3}\.\d{3})(\d)/, '$1.$2').replace(/(\d{3})(\d{1,2})$/, (m, a, b) => v.length > 9 ? `${a}-${b}` : m));

  // simulador de entrega
  $('.calcula')?.addEventListener('submit', async e => {
    e.preventDefault();
    const f = e.currentTarget, saida = $('[aria-live]', f), botao = $('button', f);
    const erro = t => { const p = document.createElement('p'); p.className = 'erro'; p.textContent = t; saida.replaceChildren(p); };
    const url = new URL(RESTINGA.frete);
    url.searchParams.set('cep', f.cep.value);
    url.searchParams.set('produto', $('input[name=variation_id]')?.value > 0 ? $('input[name=variation_id]').value : f.dataset.produto);
    url.searchParams.set('qtd', $('input.qty')?.value || 1);
    botao.disabled = true;
    try {
      const r = await fetch(url), d = await r.json();
      if (!r.ok) return erro(d.message);
      const ul = document.createElement('ul');
      d.forEach(o => {
        const li = document.createElement('li');
        li.append(...[o.nome, o.prazo, o.preco].map((t, i) => Object.assign(document.createElement(i === 2 ? 'strong' : 'span'), { textContent: t })));
        ul.append(li);
      });
      saida.replaceChildren(ul);
    } catch { erro('Não foi possível calcular agora. Tente de novo.'); } finally { botao.disabled = false; }
  });

  // cor e tamanho como botões; o <select> do WooCommerce continua mandando
  const form = $('form.variations_form'), fotos = $('.fotos');
  if (!form || !window.jQuery) return;
  const hex = JSON.parse(fotos?.dataset.hex || '{}'), porCor = JSON.parse(fotos?.dataset.cores || '{}');
  let variacoes = []; try { variacoes = JSON.parse(form.dataset.product_variations) || []; } catch {}
  const selects = $$('.variations select', form);
  const valor = n => selects.find(s => s.name === n)?.value;

  const pinta = () => selects.forEach(s => {
    const grupo = s.nextElementSibling;
    $$('button', grupo).forEach(b => {
      const on = b.dataset.v === s.value;
      b.setAttribute('aria-checked', on);
      const outros = selects.filter(o => o !== s && o.value);
      const fim = variacoes.length && s.name === 'attribute_pa_tamanho' && !variacoes.some(v => !v.esgotado && [[s.name, b.dataset.v], ...outros.map(o => [o.name, o.value])].every(([k, x]) => !v.attributes[k] || v.attributes[k] === x));
      b.classList.toggle('esgotado', !!fim);
      if (s.name === 'attribute_pa_tamanho') b.setAttribute('aria-label', b.textContent + (fim ? ', esgotado' : ''));
    });
    const marcado = $('[aria-checked=true]', grupo);
    $$('button', grupo).forEach((b, i) => { b.tabIndex = (marcado ? b === marcado : i === 0) ? 0 : -1; });
    const rot = $(`label[for="${s.id}"]`, form);
    if (rot) {
      let sp = $('span', rot);
      if (!sp) { rot.append(' '); sp = rot.appendChild(document.createElement('span')); }
      sp.textContent = s.value ? s.selectedOptions[0].textContent : '';
    }
  });
  const trocaFotos = () => {
    const lista = porCor[valor('attribute_pa_cor')];
    if (!lista || $('img', fotos)?.src === lista[0].src) return;
    fotos.replaceChildren(...lista.map(f => Object.assign(new Image(800, 1000), f)));
  };
  selects.forEach(s => {
    const g = document.createElement('div'), cor = s.name === 'attribute_pa_cor';
    g.className = 'opcoes' + (cor ? ' redondas' : '');
    g.setAttribute('role', 'radiogroup');
    g.setAttribute('aria-label', cor ? 'Cor' : 'Tamanho');
    [...s.options].filter(o => o.value).forEach(o => {
      const b = document.createElement('button');
      b.type = 'button'; b.dataset.v = o.value; b.setAttribute('role', 'radio');
      if (cor) { b.className = 'cor'; b.style.setProperty('--c', hex[o.value]); b.setAttribute('aria-label', o.textContent); b.title = o.textContent; }
      else b.textContent = o.textContent;
      b.addEventListener('click', () => { s.value = o.value; jQuery(s).trigger('change'); pinta(); trocaFotos(); });
      g.append(b);
    });
    g.addEventListener('keydown', e => {
      const d = { ArrowRight: 1, ArrowDown: 1, ArrowLeft: -1, ArrowUp: -1 }[e.key];
      if (!d) return;
      e.preventDefault();
      const bs = $$('button', g), n = bs[(bs.indexOf(document.activeElement) + d + bs.length) % bs.length];
      n.click(); n.focus();
    });
    s.after(g);
    s.parentElement.classList.add('pronto');
  });
  pinta();
  trocaFotos();
})();
