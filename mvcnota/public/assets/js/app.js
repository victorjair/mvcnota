/* app.js — Nota Técnica Bachilleres */
document.addEventListener('DOMContentLoaded', function () {

  // ── Reloj en topbar ──────────────────────────────────────
  const clockEl = document.getElementById('topbar-clock');
  if (clockEl) {
    const tick = () => {
      const now = new Date();
      clockEl.textContent = now.toLocaleTimeString('es-MX', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    };
    tick();
    setInterval(tick, 1000);
  }

  // ── Marcar ítem activo en navbar ─────────────────────────
  const currentPath = window.location.pathname;
  document.querySelectorAll('.nav-item > a').forEach(a => {
    if (a.getAttribute('href') === currentPath) {
      a.closest('.nav-item').classList.add('active');
    }
  });
  document.querySelectorAll('.nav-dropdown a').forEach(a => {
    if (a.getAttribute('href') === currentPath) {
      a.closest('.nav-group').querySelector('.nav-group-trigger').style.color = 'var(--dorado-claro)';
      a.style.borderLeftColor = 'var(--dorado)';
      a.style.color = 'var(--dorado-claro)';
    }
  });

  // ── Dropdown en móvil (click) ────────────────────────────
  document.querySelectorAll('.nav-group-trigger').forEach(btn => {
    btn.addEventListener('click', function (e) {
      const group = btn.closest('.nav-group');
      const isOpen = group.classList.contains('open');
      document.querySelectorAll('.nav-group.open').forEach(g => g.classList.remove('open'));
      if (!isOpen) group.classList.add('open');
    });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('.nav-group')) {
      document.querySelectorAll('.nav-group.open').forEach(g => g.classList.remove('open'));
    }
  });

  // ── Upload zone: drag & drop + nombre de archivo ─────────
  const zone = document.querySelector('.upload-zone');
  if (zone) {
    const input    = zone.querySelector('input[type=file]');
    const nameTag  = zone.querySelector('.upload-filename');
    const icon     = zone.querySelector('.upload-icon');

    const updateName = (file) => {
      if (file && nameTag) {
        nameTag.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg> ${file.name}`;
        nameTag.classList.add('visible');
        zone.style.borderColor = 'var(--verde-exito)';
        zone.style.background  = 'rgba(5,150,105,.04)';
      }
    };

    if (input) {
      input.addEventListener('change', () => updateName(input.files[0]));
    }

    zone.addEventListener('dragover', e => { e.preventDefault(); zone.classList.add('drag-over'); });
    zone.addEventListener('dragleave', ()  => zone.classList.remove('drag-over'));
    zone.addEventListener('drop', e => {
      e.preventDefault();
      zone.classList.remove('drag-over');
      if (e.dataTransfer.files.length && input) {
        const dt = new DataTransfer();
        dt.items.add(e.dataTransfer.files[0]);
        input.files = dt.files;
        updateName(e.dataTransfer.files[0]);
      }
    });
  }

  // ── Botón con spinner al enviar formulario ───────────────
  document.querySelectorAll('form').forEach(form => {
    form.addEventListener('submit', function () {
      const btn = form.querySelector('button[type=submit], input[type=submit]');
      if (!btn) return;
      setTimeout(() => {
        if (btn.tagName === 'BUTTON') {
          btn.disabled = true;
          btn.innerHTML = `<svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="spin"><path d="M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0"/></svg> Procesando...`;
        }
      }, 10);
    });
  });

  // ── Año actual por defecto en selector ──────────────────
  const selAnual = document.getElementById('anual');
  if (selAnual && !selAnual.dataset.locked) {
    const anioActual = new Date().getFullYear().toString();
    const opt = [...selAnual.options].find(o => o.value === anioActual);
    if (opt) opt.selected = true;
  }

  // ── Animación de entrada escalonada en cards ─────────────
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity = '1';
        entry.target.style.transform = 'translateY(0)';
      }
    });
  }, { threshold: 0.1 });

  document.querySelectorAll('.module-card').forEach(card => {
    observer.observe(card);
  });

});

// CSS para el spinner
const style = document.createElement('style');
style.textContent = `
  @keyframes spin { to { transform: rotate(360deg); } }
  .spin { animation: spin .8s linear infinite; }
`;
document.head.appendChild(style);
