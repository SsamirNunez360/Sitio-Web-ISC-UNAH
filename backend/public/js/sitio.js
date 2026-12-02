// Comportamiento del sitio público. Sin dependencias.

// Menú principal en pantallas pequeñas.
document.querySelectorAll('[data-menu-boton]').forEach((boton) => {
  const menu = document.getElementById(boton.getAttribute('aria-controls'));
  boton.addEventListener('click', () => {
    const abierto = menu.classList.toggle('menu--abierto');
    boton.setAttribute('aria-expanded', String(abierto));
    boton.querySelector('[data-icono]').textContent = abierto ? '✕' : '☰';
  });
});

// Cambio de nombre de la carrera: al hacer clic en el logo regresa al nombre anterior,
// se queda unos segundos para recordarlo y vuelve al nombre actual.
document.querySelectorAll('[data-nombre-carrera]').forEach((bloque) => {
  let ocupado = false;
  bloque.querySelector('[data-nombre-logo]').addEventListener('click', () => {
    if (ocupado) return;
    ocupado = true;
    bloque.classList.add('nombre--repeticion');
    bloque.dataset.fase = 'antes';
    setTimeout(() => (bloque.dataset.fase = 'ahora'), 5000);
    setTimeout(() => (ocupado = false), 7500);
  });
});

// Confirmación antes de eliminar (formularios con data-confirmar).
document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
  formulario.addEventListener('submit', (evento) => {
    if (!window.confirm(formulario.dataset.confirmar)) evento.preventDefault();
  });
});
