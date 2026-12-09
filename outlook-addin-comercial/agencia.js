/*
 * Panel "Asignar agencia" del complemento de Outlook "Eurosystem Comercial" (COMERCIAL-MENSAJES).
 * Es un complemento aparte de "Eurosystem Reservas": los asuntos y los archivos de reservas son otros.
 *
 * Pone el asunto COM-AGENCIA-AAAAMMDD-E|R-texto (COM = comercial; AGENCIA en mayúsculas), donde AGENCIA es el nombre comercial de la agencia
 * en el CRM. El archivador comercial guarda en SharePoint (COMERCIAL/CLIENTES/REGISTRO-GENERAL/<Agencia>)
 * los correos con ese asunto, recibidos o enviados; los demás se ignoran.
 *
 * Igual que "Asignar reserva": al redactar se escribe el asunto con Office.js; en un correo ya
 * recibido o enviado se cambia con Microsoft Graph (permiso delegado Mail-Advanced.ReadWrite.Shared).
 */
(function () {
  "use strict";

  var CONFIG = {
    tenantId: "6d5b1fd1-b4ac-4d95-ad21-cd28fe06accd",
    clientId: "57e23a72-4c47-4f88-afa7-7d5cdaaf3208", // App de Entra "Eurosystem-Outlook"
    api: new URL("../index.php/outlookapi/", window.location.href).href
  };
  CONFIG.scope = "api://" + CONFIG.clientId + "/access_as_user";
  CONFIG.scopeGraph = "https://graph.microsoft.com/Mail-Advanced.ReadWrite.Shared";

  // Mismas reglas que el archivador (comercial/asunto.php)
  var COMERCIAL = /^\s*(.+?)\s*-\s*(20\d{6})\s*-\s*([ER])\s*(?:-\s*([\s\S]*))?$/i;
  // Asunto de RESERVAS: tras E|R va el número de reserva (5 a 7 cifras). Ese correo es de Eurosystem Reservas
  // y el archivador comercial lo ignora (misma regla que es_asunto_reserva() en asunto.php).
  var NUM_RESERVA = /^(\d{5,7})(?!\d)/;
  // Código de tipo al principio: COM = comercial, PRV = proveedores (otro proyecto). Reservas no lleva código.
  var CODIGO = /^\s*(COM|PRV)\s*-\s*/i;
  var RESPUESTA = /^((?:\s*(?:RE|RV|FW|FWD|RES|ENC|TR|AW|WG)\s*:\s*)*)/i;

  var msal = null;
  var token = null;
  var elegida = null;
  var asuntoActual = "";
  var temporizador = null;
  var ultimaBusqueda = 0;
  var lectura = false; // true en un correo ya recibido o enviado (no se está redactando)

  var $ = function (id) { return document.getElementById(id); };

  Office.onReady(function (info) {
    if (info.host !== Office.HostType.Outlook) { return; }
    $("q").addEventListener("input", alEscribir);
    $("aplicar").addEventListener("click", aplicar);
    $("cancelar").addEventListener("click", function () { mostrarFormulario(false); });
    ["fecha", "tipo", "texto"].forEach(function (id) {
      $(id).addEventListener("input", actualizarVista);
      $(id).addEventListener("change", actualizarVista);
    });
    var item = Office.context.mailbox.item;
    lectura = typeof item.subject === "string";
    if (lectura) { $("aplicar").textContent = "Cambiar el asunto"; }
    if (!lectura && item.addHandlerAsync && Office.context.requirements.isSetSupported("Mailbox", "1.7")) {
      item.addHandlerAsync(Office.EventType.RecipientsChanged, function () { sugerir(); });
    }
    iniciar();
  });

  async function iniciar() {
    try {
      asuntoActual = await leerAsunto();
      $("usuario").textContent = Office.context.mailbox.userProfile.displayName || "";
      await mostrarActual();
      await sugerir();
    } catch (e) {
      estado(e.message || String(e), true);
    }
  }

  /* ---------------- Autenticación (igual que taskpane.js) ---------------- */

  async function obtenerToken(forzar) {
    if (token && !forzar) { return token; }
    token = await pedirToken(CONFIG.scope, forzar);
    return token;
  }

  async function pedirToken(scope, forzar) {
    if (!msal) {
      msal = await window.msal.createNestablePublicClientApplication({
        auth: {
          clientId: CONFIG.clientId,
          authority: "https://login.microsoftonline.com/" + CONFIG.tenantId,
          // Misma URI de redirección que ya tiene registrada la app de Entra (carpeta de Reservas)
          redirectUri: new URL("../outlook-addin/blank.html", window.location.href).href
        },
        cache: { cacheLocation: "localStorage" }
      });
    }
    var correo = Office.context.mailbox.userProfile.emailAddress;
    var cuentas = msal.getAllAccounts();
    var peticion = { scopes: [scope], forceRefresh: !!forzar };
    if (cuentas.length) { peticion.account = cuentas[0]; }
    var r;
    try {
      r = await msal.acquireTokenSilent(peticion);
    } catch (e1) {
      try {
        r = await msal.ssoSilent({ scopes: [scope], loginHint: correo });
      } catch (e2) {
        r = await msal.acquireTokenPopup({ scopes: [scope], loginHint: correo });
      }
    }
    return r.accessToken;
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
    if (!resp.ok) {
      var err = new Error(datos.error || "Eurosystem respondió con un error (" + resp.status + ").");
      err.status = resp.status;
      throw err;
    }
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
    if (lectura) { return Promise.resolve(Office.context.mailbox.item.subject || ""); }
    return promesa(function (cb) { Office.context.mailbox.item.subject.getAsync(cb); })
      .then(function (v) { return v || ""; });
  }

  /** E si el correo lo envía alguien de Eurolatina (redactando o en Enviados), R si viene de fuera. */
  function tipoPorDefecto() {
    if (!lectura) { return "E"; }
    var de = Office.context.mailbox.item.from;
    var dir = de && de.emailAddress ? de.emailAddress.toLowerCase() : "";
    return dir.indexOf("@eurolatina.") >= 0 ? "E" : "R";
  }

  async function destinatarios() {
    var item = Office.context.mailbox.item;
    var lista = [];
    var poner = function (d) {
      if (d && d.emailAddress && lista.indexOf(d.emailAddress.toLowerCase()) < 0) { lista.push(d.emailAddress.toLowerCase()); }
    };
    if (lectura) {
      [item.from, item.sender].concat(item.to || [], item.cc || []).forEach(poner);
      return lista;
    }
    for (var campo of ["to", "cc"]) {
      if (!item[campo]) { continue; }
      try {
        (await promesa(function (cb) { item[campo].getAsync(cb); })).forEach(poner);
      } catch (e) { /* sin destinatarios */ }
    }
    return lista;
  }

  /* ---------------- Datos ---------------- */

  function separarAsunto(asunto) {
    var resp = (asunto.match(RESPUESTA) || ["", ""])[1];
    var resto = asunto.slice(resp.length);
    var c = resto.match(CODIGO);
    var codigo = c ? c[1].toUpperCase() : "";
    var sinCodigo = c ? resto.slice(c[0].length) : resto;
    var m = sinCodigo.match(COMERCIAL);
    if (m) { return { respuesta: resp, codigo: codigo, agencia: m[1].trim(), fecha: m[2], tipo: m[3].toUpperCase(), texto: (m[4] || "").trim() }; }
    return { respuesta: resp, codigo: "", texto: resto.trim() };
  }

  async function mostrarActual() {
    var p = separarAsunto(asuntoActual);
    var caja = $("actual");
    var res = (p.texto || "").match(NUM_RESERVA);
    if (p.agencia && res) {
      caja.classList.remove("oculto");
      caja.textContent = "Este correo es de la reserva " + res[1] + ": se archiva en Reservas, no en Comercial. "
        + "Si en realidad es comercial, elige la agencia y quita el número de reserva del texto.";
      return;
    }
    if (!p.agencia) { caja.classList.add("oculto"); return; }
    caja.classList.remove("oculto");
    if (p.codigo === "PRV") {
      caja.textContent = "Este correo está marcado como de proveedores (PRV): no se archiva en Comercial. "
        + "Si es comercial, elige la agencia y se cambiará a COM.";
      return;
    }
    if (p.codigo !== "COM") {
      caja.textContent = "Este asunto tiene el formato antiguo, sin COM: no se archivará. "
        + "Elige la agencia y se pondrá con COM.";
      return;
    }
    try {
      var a = (await api("agencia?nombre=" + encodeURIComponent(p.agencia))).agencia;
      caja.textContent = "Este correo ya está asignado a " + a.nombre + ". Puedes cambiarla eligiendo otra.";
    } catch (e) {
      caja.textContent = "El asunto empieza por «" + p.agencia + "», pero no es una agencia del CRM: no se archivará.";
    }
  }

  async function sugerir() {
    if ($("q").value.trim()) { return; }
    var correos = await destinatarios();
    if (!correos.length) { pintar([], "", "Escribe el nombre de la agencia."); return; }
    estado("Buscando agencias de los destinatarios…");
    try {
      var r = await api("agencias_sugeridas?emails=" + encodeURIComponent(correos.join(",")));
      var titulo = r.motivo === "contacto" ? "Agencias de estos contactos"
        : r.motivo === "dominio" ? "Agencias del mismo dominio" : "";
      pintar(r.agencias, titulo, r.agencias.length ? "" : "No se reconoce la agencia de estos correos. Búscala arriba.");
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
      var r = await api("agencias?q=" + encodeURIComponent(q));
      if (n !== ultimaBusqueda) { return; }
      pintar(r.agencias, "Resultados", r.agencias.length ? "" : "No se encontró ninguna agencia activa con ese nombre.");
    } catch (e) {
      estado(e.message, true);
    }
  }

  function pintar(agencias, titulo, mensaje) {
    estado(mensaje || "");
    $("titulo-lista").textContent = agencias.length ? titulo : "";
    var ul = $("lista");
    ul.innerHTML = "";
    agencias.forEach(function (a) {
      var li = document.createElement("li");
      li.tabIndex = 0;
      li.innerHTML = '<div class="r-agencia"></div><div class="r-det"></div>';
      li.querySelector(".r-agencia").textContent = a.nombre;
      li.querySelector(".r-det").textContent = [a.razon_social && a.razon_social !== a.nombre ? a.razon_social : "", a.ciudad || ""]
        .filter(Boolean).join(" · ");
      li.addEventListener("click", function () { elegir(a, li); });
      li.addEventListener("keydown", function (e) { if (e.key === "Enter") { elegir(a, li); } });
      ul.appendChild(li);
    });
  }

  /* ---------------- Asunto ---------------- */

  function elegir(a, li) {
    elegida = a;
    Array.prototype.forEach.call(document.querySelectorAll(".lista li"), function (x) { x.classList.remove("elegida"); });
    li.classList.add("elegida");
    var p = separarAsunto(asuntoActual);
    $("fecha").value = p.fecha || (lectura ? fechaCorreo() : hoy());
    $("tipo").value = p.tipo || tipoPorDefecto();
    $("texto").value = textoLibre(p.texto, elegida.nombre);
    mostrarFormulario(true);
    actualizarVista();
  }

  /**
   * Texto libre sin repetir la estructura: quita prefijos AGENCIA-AAAAMMDD-E|R- anidados (p. ej. de un asunto
   * comercial anterior), el nombre de la agencia al principio y cualquier fecha AAAAMMDD suelta, para que
   * la fecha solo aparezca una vez, en su sitio.
   */
  function textoLibre(texto, nombre) {
    var t = (texto || "").trim(), m, antes;
    do {
      antes = t;
      t = t.replace(RESPUESTA, "").replace(CODIGO, "");
      m = t.match(COMERCIAL);
      if (m) { t = (m[4] || "").trim(); }
      if (nombre && t.toUpperCase().indexOf(nombre.toUpperCase()) === 0) { t = t.slice(nombre.length); }
      t = t.replace(/^[\s\-_]*(?:[ER]\s*-\s*)?/i, function (x) { return /[ER]/i.test(x) && /-/.test(x) ? "" : x.replace(/^[\s\-_]+/, ""); });
    } while (t !== antes);
    t = t.replace(/(^|[\s\-_\/(])20\d{6}(?=$|[\s\-_\/)])/g, "$1");
    return t.replace(/\s*-\s*(?=-)/g, "").replace(/^[\s\-_]+|[\s\-_]+$/g, "").replace(/\s+/g, " ");
  }

  function componer() {
    var p = separarAsunto(asuntoActual);
    var limpio = function (s) { return s.replace(/\s+/g, " ").trim(); };
    var texto = textoLibre(limpio($("texto").value), elegida.nombre);
    return p.respuesta + ["COM", limpio(elegida.nombre).toUpperCase(), limpio($("fecha").value), $("tipo").value].join("-") + (texto ? "-" + texto : "");
  }

  function actualizarVista() {
    if (!elegida) { return; }
    $("vista").textContent = componer();
  }

  async function aplicar() {
    var boton = $("aplicar");
    boton.disabled = true;
    try {
      var f = $("fecha").value.trim();
      var d = new Date(+f.slice(0, 4), +f.slice(4, 6) - 1, +f.slice(6, 8));
      if (!/^20\d{6}$/.test(f) || d.getDate() !== +f.slice(6, 8)) { throw new Error("La fecha tiene que ser AAAAMMDD."); }
      if (NUM_RESERVA.test($("texto").value.trim())) {
        throw new Error("El texto empieza por un número de reserva: así sería un correo de Reservas y no se archivaría en Comercial. Quita el número del texto.");
      }
      var nuevo = componer();
      if (lectura) {
        await cambiarAsuntoGuardado(nuevo);
      } else {
        await promesa(function (cb) { Office.context.mailbox.item.subject.setAsync(nuevo, cb); });
      }
      asuntoActual = nuevo;
      aviso(lectura
        ? "Listo: asunto cambiado. Se archivará en la carpeta de " + elegida.nombre + " en unos minutos (Outlook puede tardar un momento en mostrar el nuevo asunto)."
        : "Listo: al enviarlo se archivará en la carpeta de " + elegida.nombre + ".", false);
      mostrarFormulario(false);
      mostrarActual();
    } catch (e) {
      aviso((e && e.message) || "No se pudo cambiar el asunto.", true);
    } finally {
      boton.disabled = false;
    }
  }

  /** Cambia el asunto de un correo ya recibido o enviado con Graph (también en buzones compartidos). */
  async function cambiarAsuntoGuardado(nuevo) {
    var item = Office.context.mailbox.item;
    var buzon = "me";
    if (item.getSharedPropertiesAsync && Office.context.requirements.isSetSupported("Mailbox", "1.8")) {
      try {
        var sp = await promesa(function (cb) { item.getSharedPropertiesAsync(cb); });
        if (sp && sp.targetMailbox) { buzon = "users/" + encodeURIComponent(sp.targetMailbox); }
      } catch (e) { /* no es un buzón compartido */ }
    }
    var id = Office.context.mailbox.convertToRestId(item.itemId, Office.MailboxEnums.RestVersion.v2_0);
    var url = "https://graph.microsoft.com/v1.0/" + buzon + "/messages/" + encodeURIComponent(id);
    var intento = async function (forzar) {
      var t = await pedirToken(CONFIG.scopeGraph, forzar);
      return fetch(url, {
        method: "PATCH",
        headers: { Authorization: "Bearer " + t, "Content-Type": "application/json" },
        body: JSON.stringify({ subject: nuevo })
      });
    };
    var resp = await intento(false);
    if (resp.status === 401) { resp = await intento(true); }
    if (!resp.ok) {
      var det = "";
      try { det = ((await resp.json()).error || {}).message || ""; } catch (e) { /* sin detalle */ }
      if (resp.status === 403) { throw new Error("Microsoft no dejó cambiar el asunto (sin permiso sobre este buzón)."); }
      throw new Error("No se pudo cambiar el asunto (" + resp.status + (det ? ": " + det : "") + ").");
    }
  }

  /* ---------------- Utilidades ---------------- */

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

  function aaaammdd(d) {
    return d.getFullYear() + String(d.getMonth() + 1).padStart(2, "0") + String(d.getDate()).padStart(2, "0");
  }

  function hoy() { return aaaammdd(new Date()); }

  function fechaCorreo() {
    var d = Office.context.mailbox.item.dateTimeCreated;
    return (d instanceof Date && !isNaN(d)) ? aaaammdd(d) : hoy();
  }
})();
