/*
 * Panel "Asignar reserva" del complemento de Outlook de Eurosystem.
 *
 * 1. Obtiene un token de Microsoft 365 con la sesión de Outlook (autenticación anidada, NAA).
 * 2. Pide a Eurosystem (outlookapi) las reservas de los destinatarios o las que se busquen.
 * 3. Al elegir una, compone el asunto PREFIJO-AAAAMMDD-E-ID-INICIALES-texto y lo escribe.
 */
(function () {
  "use strict";

  var CONFIG = {
    tenantId: "6d5b1fd1-b4ac-4d95-ad21-cd28fe06accd",
    clientId: "57e23a72-4c47-4f88-afa7-7d5cdaaf3208", // App de Entra "Eurosystem-Outlook"
    api: new URL("../index.php/outlookapi/", window.location.href).href,
    prefijos: ["OPERACIONES", "EUROLATINA CUE", "EUROLATINA UIO", "AEREOS", "RESERVAS"],
    prefijoPorDefecto: "OPERACIONES"
  };
  CONFIG.scope = "api://" + CONFIG.clientId + "/access_as_user";

  // Mismo patrón que usa el archivador de correos
  var CODIGO = /-\s*([ER])\s*-\s*(\d{4,7})\s*-/i;
  var RESPUESTA = /^((?:\s*(?:RE|RV|FW|FWD|RES|ENC|TR|AW|WG)\s*:\s*)*)/i;

  var msal = null;
  var token = null;
  var yo = { iniciales: "", nombre: "" };
  var elegida = null;
  var asuntoActual = "";
  var temporizador = null;
  var ultimaBusqueda = 0;

  var $ = function (id) { return document.getElementById(id); };

  Office.onReady(function (info) {
    if (info.host !== Office.HostType.Outlook) { return; }
    $("q").addEventListener("input", alEscribir);
    $("aplicar").addEventListener("click", aplicar);
    $("cancelar").addEventListener("click", function () { mostrarFormulario(false); });
    ["prefijo", "iniciales", "fecha", "texto"].forEach(function (id) {
      $(id).addEventListener("input", actualizarVista);
    });
    var item = Office.context.mailbox.item;
    if (item.addHandlerAsync && Office.context.requirements.isSetSupported("Mailbox", "1.7")) {
      item.addHandlerAsync(Office.EventType.RecipientsChanged, function () { sugerir(); });
    }
    iniciar();
  });

  async function iniciar() {
    rellenarPrefijos();
    try {
      asuntoActual = await leerAsunto();
      var info = await api("yo");
      yo = info;
      $("usuario").textContent = (info.nombre || "") + (info.iniciales ? " · " + info.iniciales : "");
      await mostrarActual();
      await sugerir();
    } catch (e) {
      estado(e.message || String(e), true);
    }
  }

  /* ---------------- Autenticación ---------------- */

  async function obtenerToken(forzar) {
    if (token && !forzar) { return token; }
    if (CONFIG.clientId.indexOf("PENDIENTE") === 0) {
      throw new Error("Falta configurar la app de Microsoft 365 del complemento.");
    }
    if (!msal) {
      msal = await window.msal.createNestablePublicClientApplication({
        auth: {
          clientId: CONFIG.clientId,
          authority: "https://login.microsoftonline.com/" + CONFIG.tenantId,
          redirectUri: new URL("blank.html", window.location.href).href
        },
        cache: { cacheLocation: "localStorage" }
      });
    }
    var correo = Office.context.mailbox.userProfile.emailAddress;
    var cuentas = msal.getAllAccounts();
    var peticion = { scopes: [CONFIG.scope], forceRefresh: !!forzar };
    if (cuentas.length) { peticion.account = cuentas[0]; }
    var r;
    try {
      r = await msal.acquireTokenSilent(peticion);
    } catch (e1) {
      try {
        r = await msal.ssoSilent({ scopes: [CONFIG.scope], loginHint: correo });
      } catch (e2) {
        r = await msal.acquireTokenPopup({ scopes: [CONFIG.scope], loginHint: correo });
      }
    }
    token = r.accessToken;
    return token;
  }

  async function api(ruta, reintento) {
    var t = await obtenerToken(false);
    var resp = await fetch(CONFIG.api + ruta, {
      headers: { Authorization: "Bearer " + t, Accept: "application/json" },
      cache: "no-store"
    });
    if (resp.status === 401 && !reintento) {
      token = null;
      await obtenerToken(true);
      return api(ruta, true);
    }
    var datos = {};
    try { datos = await resp.json(); } catch (e) { /* respuesta vacía */ }
    if (!resp.ok) { throw new Error(datos.error || "Eurosystem respondió con un error (" + resp.status + ")."); }
    return datos;
  }

  /* ---------------- Outlook ---------------- */

  function promesa(fn) {
    return new Promise(function (ok, ko) {
      fn(function (r) {
        if (r.status === Office.AsyncResultStatus.Succeeded) { ok(r.value); } else { ko(r.error); }
      });
    });
  }

  function leerAsunto() {
    return promesa(function (cb) { Office.context.mailbox.item.subject.getAsync(cb); })
      .then(function (v) { return v || ""; });
  }

  async function destinatarios() {
    var item = Office.context.mailbox.item;
    var lista = [];
    for (var campo of ["to", "cc"]) {
      if (!item[campo]) { continue; }
      try {
        var v = await promesa(function (cb) { item[campo].getAsync(cb); });
        v.forEach(function (d) { if (d.emailAddress) { lista.push(d.emailAddress.toLowerCase()); } });
      } catch (e) { /* sin destinatarios */ }
    }
    return lista;
  }

  /* ---------------- Datos ---------------- */

  async function mostrarActual() {
    var m = asuntoActual.match(CODIGO);
    var caja = $("actual");
    if (!m) { caja.classList.add("oculto"); return; }
    caja.classList.remove("oculto");
    caja.textContent = "Este correo ya lleva la reserva " + m[2] + ".";
    try {
      var r = (await api("reserva?id=" + encodeURIComponent(m[2]))).reserva;
      caja.textContent = "Este correo ya lleva la reserva " + r.id + " · " + (r.agencia || "") +
        (r.pasajero ? " · " + r.pasajero : "") + ". Puedes cambiarla eligiendo otra.";
    } catch (e) {
      caja.textContent = "El asunto lleva la reserva " + m[2] + ", pero no aparece en Eurosystem.";
    }
  }

  async function sugerir() {
    if ($("q").value.trim()) { return; }
    var correos = await destinatarios();
    if (!correos.length) {
      pintar([], "", "Escribe un número de reserva o el nombre de la agencia.");
      return;
    }
    estado("Buscando reservas de los destinatarios…");
    try {
      var r = await api("sugerencias?emails=" + encodeURIComponent(correos.join(",")));
      var titulo = r.motivo === "contacto" ? "Reservas de estos contactos"
        : r.motivo === "dominio" ? "Reservas de la misma agencia" : "";
      pintar(r.reservas, titulo, r.reservas.length ? "" : "No hay reservas de estos destinatarios. Búscala arriba.");
    } catch (e) {
      estado(e.message, true);
    }
  }

  function alEscribir() {
    clearTimeout(temporizador);
    temporizador = setTimeout(buscar, 350);
  }

  async function buscar() {
    var q = $("q").value.trim();
    if (!q) { sugerir(); return; }
    if (q.length < 2) { return; }
    var n = ++ultimaBusqueda;
    estado("Buscando…");
    try {
      var r = await api("buscar?q=" + encodeURIComponent(q));
      if (n !== ultimaBusqueda) { return; }
      pintar(r.reservas, "Resultados", r.reservas.length ? "" : "No se encontró ninguna reserva.");
    } catch (e) {
      estado(e.message, true);
    }
  }

  function pintar(reservas, titulo, mensaje) {
    estado(mensaje || "");
    $("titulo-lista").textContent = reservas.length ? titulo : "";
    var ul = $("lista");
    ul.innerHTML = "";
    reservas.forEach(function (r) {
      var li = document.createElement("li");
      li.tabIndex = 0;
      li.innerHTML =
        '<div class="r-cab"><span class="r-id"></span><span class="r-fmt"></span></div>' +
        '<div class="r-agencia"></div><div class="r-det"></div>';
      li.querySelector(".r-id").textContent = r.id;
      li.querySelector(".r-fmt").textContent = [r.formato, r.estatus].filter(Boolean).join(" · ");
      li.querySelector(".r-agencia").textContent = [r.agencia, r.contacto].filter(Boolean).join(" · ");
      li.querySelector(".r-det").textContent = [
        r.pasajero ? r.pasajero + (r.pax > 1 ? " (" + r.pax + " pax)" : "") : "",
        r.inicio && r.inicio !== "0000-00-00" ? "Viaja " + fechaCorta(r.inicio) : "",
        r.operador || ""
      ].filter(Boolean).join(" · ");
      li.addEventListener("click", function () { elegir(r, li); });
      li.addEventListener("keydown", function (e) { if (e.key === "Enter") { elegir(r, li); } });
      ul.appendChild(li);
    });
  }

  /* ---------------- Asunto ---------------- */

  function elegir(r, li) {
    elegida = r;
    Array.prototype.forEach.call(document.querySelectorAll(".lista li"), function (x) { x.classList.remove("elegida"); });
    li.classList.add("elegida");
    var partes = separarAsunto(asuntoActual);
    $("prefijo").value = partes.prefijo || leerAjuste("prefijo") || CONFIG.prefijoPorDefecto;
    $("iniciales").value = partes.iniciales || yo.iniciales || (r.iniciales_operador || "").toUpperCase();
    $("fecha").value = hoy();
    $("texto").value = partes.texto || (r.pasajero || r.agencia || "");
    mostrarFormulario(true);
    actualizarVista();
  }

  /**
   * Separa un asunto en sus partes. Reconoce el formato
   * PREFIJO-AAAAMMDD-E-ID-INICIALES-texto, y si no lo tiene todo el asunto es "texto".
   */
  function separarAsunto(asunto) {
    var resp = (asunto.match(RESPUESTA) || ["", ""])[1];
    var resto = asunto.slice(resp.length);
    var m = resto.match(/^(.*?)-\s*(\d{8})\s*-\s*([ER])\s*-\s*(\d{4,7})\s*-\s*(?:([A-ZÑ]{2,4})\s*-)?\s*(.*)$/);
    if (m) {
      return { respuesta: resp, prefijo: m[1].trim(), fecha: m[2], letra: m[3].toUpperCase(), iniciales: m[5] || "", texto: m[6] };
    }
    var c = resto.match(CODIGO);
    if (c) {
      // Lleva el código pero no el formato completo: se conserva lo que hay alrededor.
      return { respuesta: resp, texto: resto.replace(CODIGO, " ").replace(/\s+/g, " ").trim(), letra: c[1].toUpperCase() };
    }
    return { respuesta: resp, texto: resto.trim() };
  }

  function componer() {
    var partes = separarAsunto(asuntoActual);
    var limpio = function (s) { return s.replace(/\s+/g, " ").trim(); };
    var segmentos = [
      limpio($("prefijo").value).toUpperCase(),
      limpio($("fecha").value),
      partes.letra || "E",
      String(elegida.id)
    ].filter(Boolean);
    var ini = limpio($("iniciales").value).toUpperCase();
    var texto = limpio($("texto").value);
    var asunto = segmentos.join("-") + "-" + (ini ? ini + "-" : "") + texto;
    return partes.respuesta + asunto;
  }

  function actualizarVista() {
    if (!elegida) { return; }
    $("vista").textContent = componer();
  }

  async function aplicar() {
    var boton = $("aplicar");
    boton.disabled = true;
    try {
      var nuevo = componer();
      if (!CODIGO.test(nuevo)) { throw new Error("El asunto no quedaría con el código de reserva."); }
      if (!/^\d{8}$/.test($("fecha").value.trim())) { throw new Error("La fecha tiene que ser AAAAMMDD."); }
      await promesa(function (cb) { Office.context.mailbox.item.subject.setAsync(nuevo, cb); });
      asuntoActual = nuevo;
      guardarAjuste("prefijo", $("prefijo").value.trim().toUpperCase());
      aviso("Listo: el correo quedará archivado en la reserva " + elegida.id + ".", false);
      mostrarFormulario(false);
      mostrarActual();
    } catch (e) {
      aviso((e && e.message) || "No se pudo cambiar el asunto.", true);
    } finally {
      boton.disabled = false;
    }
  }

  /* ---------------- Utilidades ---------------- */

  function rellenarPrefijos() {
    var dl = $("prefijos");
    var guardado = leerAjuste("prefijo");
    var lista = CONFIG.prefijos.slice();
    if (guardado && lista.indexOf(guardado) < 0) { lista.unshift(guardado); }
    lista.forEach(function (p) {
      var o = document.createElement("option");
      o.value = p;
      dl.appendChild(o);
    });
  }

  function leerAjuste(k) {
    try { return Office.context.roamingSettings.get(k) || ""; } catch (e) { return ""; }
  }

  function guardarAjuste(k, v) {
    try {
      Office.context.roamingSettings.set(k, v);
      Office.context.roamingSettings.saveAsync();
    } catch (e) { /* no es importante */ }
  }

  function mostrarFormulario(si) {
    $("formulario").classList.toggle("oculto", !si);
    if (si) { $("aviso").classList.add("oculto"); $("formulario").scrollIntoView({ behavior: "smooth" }); }
  }

  function estado(texto, esError) {
    var e = $("estado");
    e.textContent = texto || "";
    e.classList.toggle("error", !!esError);
  }

  function aviso(texto, esError) {
    var a = $("aviso");
    a.textContent = texto;
    a.className = "aviso " + (esError ? "error" : "ok");
  }

  function hoy() {
    var d = new Date();
    return d.getFullYear() + String(d.getMonth() + 1).padStart(2, "0") + String(d.getDate()).padStart(2, "0");
  }

  function fechaCorta(iso) {
    var p = String(iso).slice(0, 10).split("-");
    return p.length === 3 ? p[2] + "/" + p[1] + "/" + p[0] : iso;
  }
})();
