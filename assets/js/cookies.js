// cookies.js — Manejo de cookies y color del texto

// --- Funciones generales para manejar cookies ---
function setCookie(name, value, days) {
  const date = new Date();
  date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
  const expires = "expires=" + date.toUTCString();
  document.cookie = `${name}=${value};${expires};path=/;SameSite=Strict;Secure`;
}

function getCookie(name) {
  const cname = name + "=";
  const decodedCookie = decodeURIComponent(document.cookie);
  const ca = decodedCookie.split(';');
  for (let c of ca) {
    while (c.charAt(0) === ' ') c = c.substring(1);
    if (c.indexOf(cname) === 0) return c.substring(cname.length, c.length);
  }
  return "";
}

function deleteCookie(name) {
  document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;SameSite=Strict;Secure`;
}

// --- Control del color del texto ---
document.addEventListener("DOMContentLoaded", () => {
  const colorGuardado = getCookie("color_letra");

  if (colorGuardado) {
    document.body.style.color = colorGuardado;
  }

  const selector = document.getElementById("colorSelector");
  if (selector) {
    // Establece el valor actual
    selector.value = colorGuardado || "#212529";

    selector.addEventListener("input", (e) => {
      const color = e.target.value;
      document.body.style.color = color;
      setCookie("color_letra", color, 365);
    });
  }
});









// --- Funciones para manejar cookies ---
function setCookie(name, value, days) {
  const date = new Date();
  date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
  const expires = "expires=" + date.toUTCString();
  document.cookie = `${name}=${value};${expires};path=/;SameSite=Strict;Secure`;
}

function getCookie(name) {
  const cname = name + "=";
  const decodedCookie = decodeURIComponent(document.cookie);
  const ca = decodedCookie.split(';');
  for (let c of ca) {
    while (c.charAt(0) === ' ') c = c.substring(1);
    if (c.indexOf(cname) === 0) return c.substring(cname.length, c.length);
  }
  return "";
}

function deleteCookie(name) {
  document.cookie = `${name}=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;SameSite=Strict;Secure`;
}

// --- Aviso de cookies ---
document.addEventListener("DOMContentLoaded", () => {
  const consent = getCookie("AceptoCookie");
  const banner = document.getElementById("cookieBanner");

  if (!consent && banner) {
    banner.style.display = "block";
  }

  document.getElementById("acceptCookies").addEventListener("click", () => {
    setCookie("AceptoCookie", "accepted", 365);
    banner.style.display = "none";
  });
});
