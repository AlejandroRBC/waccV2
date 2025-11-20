

// === Gestión de Tema con LocalStorage ===

// Verificar tema almacenado al cargar
document.addEventListener("DOMContentLoaded", () => {
  const temaGuardado = localStorage.getItem("tema");
  if (temaGuardado === "oscuro") {
    activarTemaOscuro();
  } else {
    activarTemaClaro();
  }

  // Botón de cambio de tema
  const boton = document.getElementById("btn-tema");
  if (boton) {
    boton.addEventListener("click", cambiarTema);
  }
});

// Cambiar tema
function cambiarTema() {
  const temaActual = document.body.dataset.tema;
  if (temaActual === "oscuro") {
    activarTemaClaro();
    localStorage.setItem("tema", "claro");
  } else {
    activarTemaOscuro();
    localStorage.setItem("tema", "oscuro");
  }
}

// Activar tema oscuro
function activarTemaOscuro() {
  document.body.dataset.tema = "oscuro";
  document.body.classList.add("tema-oscuro");
  document.body.classList.remove("tema-claro");

  const boton = document.getElementById("btn-tema");
  if (boton) boton.innerHTML = `<i class="bi bi-sun-fill"></i> Modo Claro`;
}

// Activar tema claro
function activarTemaClaro() {
  document.body.dataset.tema = "claro";
  document.body.classList.add("tema-claro");
  document.body.classList.remove("tema-oscuro");

  const boton = document.getElementById("btn-tema");
  if (boton) boton.innerHTML = `<i class="bi bi-moon-fill"></i> Modo Oscuro`;
}


// === Gestión de Idioma con SessionStorage ===

// Traducciones básicas
const traducciones = {
  es: {
    titulo: "Sistema de Costumbres Andinas",
    menu_costumbres: "Costumbres",
    menu_comunidades: "Comunidades",
    menu_festividades: "Festividades",
    menu_participantes: "Participantes",
    cambiar_idioma: "Cambiar Idioma",
  },
  en: {
    titulo: "Andean Traditions System",
    menu_costumbres: "Traditions",
    menu_comunidades: "Communities",
    menu_festividades: "Festivities",
    menu_participantes: "Participants",
    cambiar_idioma: "Change Language",
  },
  qu: {
    titulo: "Andino Ruraykunapa Sistema",
    menu_costumbres: "Ruraykuna",
    menu_comunidades: "Ayllukuna",
    menu_festividades: "Raymikuna",
    menu_participantes: "Runakuna",
    cambiar_idioma: "Simita Tukuy",
  }
};

// Al cargar, aplicar el idioma guardado o español por defecto
document.addEventListener("DOMContentLoaded", () => {
  const idiomaGuardado = sessionStorage.getItem("idioma") || "es";
  aplicarIdioma(idiomaGuardado);

  const selectIdioma = document.getElementById("select-idioma");
  if (selectIdioma) {
    selectIdioma.value = idiomaGuardado;
    selectIdioma.addEventListener("change", (e) => {
      const nuevoIdioma = e.target.value;
      sessionStorage.setItem("idioma", nuevoIdioma);
      aplicarIdioma(nuevoIdioma);
    });
  }
});

// Función para aplicar traducciones dinámicamente
function aplicarIdioma(lang) {
  const textos = traducciones[lang];
  if (!textos) return;

  // Cambiar textos según IDs definidos en la vista
  for (const id in textos) {
    const elemento = document.getElementById(id);
    if (elemento) elemento.textContent = textos[id];
  }

  // Cambiar el título de la página
  document.title = textos.titulo;
}


// Integrar cookies con LocalStorage y SessionStorage
document.addEventListener("DOMContentLoaded", () => {
  const savedTheme = getCookie("theme_preference");
  if (savedTheme) {
    document.body.setAttribute("data-theme", savedTheme);
  }

  // Guardar automáticamente el tema como cookie
  const currentTheme = localStorage.getItem("theme");
  if (currentTheme) {
    setCookie("theme_preference", currentTheme, 30);
  }
});
