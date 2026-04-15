/* =============================================
   MUEBLES AURORA CRUZ — Main JS
   ============================================= */

// ---- Menú hamburguesa ----
const navToggle = document.getElementById('nav-toggle');
const navLinks  = document.getElementById('nav-links');

navToggle.addEventListener('click', () => {
  const isOpen = navLinks.classList.toggle('open');
  navToggle.classList.toggle('open', isOpen);
  navToggle.setAttribute('aria-expanded', isOpen);
});

// Cerrar menú al hacer clic en un enlace
navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    navLinks.classList.remove('open');
    navToggle.classList.remove('open');
    navToggle.setAttribute('aria-expanded', false);
  });
});

// ---- Formulario de contacto ----
const form       = document.getElementById('form-contacto');
const formMsg    = document.getElementById('form-message');
const submitBtn  = form ? form.querySelector('.form-submit') : null;

if (form) {
  form.addEventListener('submit', async (e) => {
    e.preventDefault();

    const nombre   = form.nombre.value.trim();
    const telefono = form.telefono.value.trim();

    // Validación mínima en cliente
    if (!nombre || !telefono) {
      showMessage('Por favor, rellena nombre y teléfono.', 'error');
      return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Enviando...';

    try {
      const data = new FormData(form);
      const res  = await fetch(form.action, { method: 'POST', body: data });
      const json = await res.json();

      if (json.ok) {
        showMessage('Consulta enviada. Te contactamos pronto.', 'success');
        form.reset();
      } else {
        showMessage(json.error || 'Ha ocurrido un error. Inténtalo de nuevo.', 'error');
      }
    } catch {
      showMessage('No se pudo enviar. Llámanos al 666 447 291.', 'error');
    } finally {
      submitBtn.disabled = false;
      submitBtn.textContent = 'Enviar consulta';
    }
  });
}

function showMessage(text, type) {
  formMsg.textContent = text;
  formMsg.className   = `form-message visible ${type}`;
}
