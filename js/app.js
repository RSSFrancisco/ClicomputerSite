/** Static HTML is the source of content; JavaScript only enhances interaction. */
const App = (() => {
  'use strict';
  function initProjectFilters() {
    const filters = document.querySelector('.project-filters');
    if (!filters) return;
    filters.addEventListener('click', (event) => {
      const button = event.target.closest('[data-filter]');
      if (!button) return;
      filters.querySelectorAll('[data-filter]').forEach((item) => {
        const selected = item === button;
        item.classList.toggle('active', selected);
        item.setAttribute('aria-pressed', String(selected));
      });
      document.querySelectorAll('.project-card').forEach((card) => {
        card.parentElement.hidden = button.dataset.filter !== 'all' && card.dataset.category !== button.dataset.filter;
      });
    });
    filters.querySelectorAll('[data-filter]').forEach((button) => {
      button.setAttribute('aria-pressed', String(button.classList.contains('active')));
    });
    filters.hidden = false;
    function showLinkedProject() {
      if (!window.location.hash.startsWith('#proyecto-')) return;
      const target = document.getElementById(window.location.hash.slice(1));
      if (!target?.matches('.project-card')) return;
      // Un filtro previo no debe ocultar un proyecto seleccionado desde la búsqueda.
      filters.querySelector('[data-filter="all"]').click();
      target.scrollIntoView({ block: 'start' });
    }
    window.addEventListener('hashchange', showLinkedProject);
    document.addEventListener('click', (event) => {
      const link = event.target.closest('.site-search-result');
      // Repetir el mismo enlace no dispara hashchange, pero debe quitar un filtro nuevo.
      if (link?.href === window.location.href && !event.ctrlKey && !event.metaKey && !event.shiftKey && !event.altKey) {
        showLinkedProject();
      }
    });
    showLinkedProject();
  }
  function initUsecaseSwitcher() {
    const switcher = document.querySelector('[data-usecase-switcher]');
    if (!switcher) return;
    const tabs = Array.from(switcher.querySelectorAll('[role="tab"]'));
    const panels = Array.from(switcher.querySelectorAll('[role="tabpanel"]'));
    function activate(tab, moveFocus = false) {
      tabs.forEach((item) => {
        const selected = item === tab;
        item.setAttribute('aria-selected', String(selected));
        item.setAttribute('tabindex', selected ? '0' : '-1');
      });
      panels.forEach((panel) => {
        panel.hidden = panel.id !== tab.getAttribute('aria-controls');
      });
      if (moveFocus) tab.focus();
    }
    tabs.forEach((tab, index) => {
      tab.addEventListener('click', () => activate(tab));
      tab.addEventListener('keydown', (event) => {
        if (event.key !== 'ArrowRight' && event.key !== 'ArrowLeft') return;
        event.preventDefault();
        const next = (index + (event.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
        activate(tabs[next], true);
      });
    });
  }
  function initWhatsAppPresets() {
    const container = document.querySelector('[data-wa-presets]');
    const link = document.getElementById('contactWhatsApp');
    if (!container || !link) return;
    const baseHref = link.getAttribute('href').split('?')[0];
    container.addEventListener('click', (event) => {
      const button = event.target.closest('[data-wa-text]');
      if (!button) return;
      const wasActive = button.classList.contains('is-active');
      container.querySelectorAll('[data-wa-text]').forEach((item) => item.classList.remove('is-active'));
      if (wasActive) {
        link.setAttribute('href', baseHref);
        return;
      }
      button.classList.add('is-active');
      link.setAttribute('href', baseHref + '?text=' + encodeURIComponent(button.dataset.waText));
    });
  }
  function init() {
    const modules = [
      () => ThemeSwitcher.init(), () => NavbarController.init(),
      () => Animations.init(), () => SearchController.init(),
      initProjectFilters, initUsecaseSwitcher, initWhatsAppPresets
    ];
    modules.forEach((initModule) => {
      try { initModule(); } catch (error) { console.warn('Clicomputer: mejora opcional no disponible.', error); }
    });
    const year = document.getElementById('currentYear');
    if (year) year.textContent = new Date().getFullYear();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
  else init();
  return { init };
})();
