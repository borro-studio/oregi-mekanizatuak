// Legal pages: show the language chosen on the rest of the site
(() => {
  const langs = ['es', 'eu', 'en'];
  const apply = (lang) => {
    const current = langs.includes(lang) ? lang : 'es';
    document.documentElement.lang = current;
    document.querySelectorAll('body [lang]').forEach((el) => { el.hidden = el.getAttribute('lang') !== current; });
    document.querySelectorAll('.legal-lang button').forEach((b) => b.classList.toggle('active', b.dataset.lang === current));
    document.title = document.documentElement.dataset.titles.split('|')[langs.indexOf(current)] + ' — Oregi Mekanizatuak';
    localStorage.setItem('oregiLang', current);
  };
  document.querySelectorAll('.legal-lang button').forEach((b) => b.addEventListener('click', () => apply(b.dataset.lang)));
  apply(localStorage.getItem('oregiLang') || 'es');
})();
