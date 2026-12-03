/** (Sin uso en la vista) Abre el correo en Outlook web, en el buzón de quien lo pulsa. */
function urlOutlook(id) {
    return id ? path + "index.php/correos/outlook?id=" + id : "";
}

function abrirEnOutlook(id) {
    var u = urlOutlook(id);
    if (u) window.open(u, "_blank");
}

/** Enlace al visor web de OneDrive (carpeta con el archivo) en vez del enlace directo, que para
 *  .msg/.eml hace que el navegador lo descargue. */
function urlOneDrive(web) {
    if (!web) return "";
    var m = /^(https:\/\/[^\/]+)(\/personal\/[^\/]+)(\/[^?#]*)/.exec(web);
    if (!m) return web;
    var ruta = decodeURIComponent(m[2] + m[3]);
    var padre = ruta.substring(0, ruta.lastIndexOf("/"));
    return m[1] + m[2] + "/_layouts/15/onedrive.aspx?id=" + encodeURIComponent(ruta) + "&parent=" + encodeURIComponent(padre);
}

/** «Abrir en la aplicación» (cliente de OneDrive de Windows → Outlook de escritorio). */
function urlApp(id) {
    return id ? path + "index.php/correos/app?id=" + id : "";
}

// Si el correo es de la carga histórica, al pulsar el botón se copia a OneDrive y el OneDrive del PC
// necesita unos segundos para verlo antes de poder abrirlo en Outlook: se espera con una cuenta atrás.
var preparados = {};
var ESPERA_NUEVO = 30000;

function prepararApp(id) {
    if (!id || preparados[id]) return;
    var p = { listo: $.getJSON(urlApp(id)), t: Date.now() };
    p.listo.done(function (r) { if (r && r.nuevo) p.copiado = Date.now(); });
    preparados[id] = p;
}

function abrirEnApp(id) {
    prepararApp(id);
    var p = preparados[id];
    $("#dcAviso").text("Preparando el correo en OneDrive…").show();
    p.listo.done(function (r) {
        if (!r || !r.url) { $("#dcAviso").text((r && r.error) || "No se pudo abrir en la aplicación."); delete preparados[id]; return; }
        var falta = p.copiado ? ESPERA_NUEVO - (Date.now() - p.copiado) : 0;
        var tic = function () {
            if (falta <= 0) { $("#dcAviso").hide(); window.location.href = r.url; return; }
            $("#dcAviso").text("Correo copiado a OneDrive. Se abre en Outlook en " + Math.ceil(falta / 1000) + " s…");
            falta -= 1000; setTimeout(tic, 1000);
        };
        tic();
    }).fail(function () { $("#dcAviso").text("No se pudo abrir en la aplicación. Usa el visor para leerlo."); delete preparados[id]; });
}

$(document).ready(function () {
    $(".correo-fila").click(function (ev) {
        var f = $(this), id = f.data("id");
        $(".correo-fila").removeClass("activa");
        f.addClass("activa");
        $("#dcAsunto").text(f.data("asunto"));
        $("#dcFecha").text(f.data("fecha"));
        $("#dcDe").text(f.data("de"));
        $("#dcPara").text(f.data("para"));
        $("#dcCc").text(f.data("cc"));
        $("#dcCcFila").toggle(!!f.data("cc"));
        var adj = f.data("adjuntos") || [];
        $("#dcAdj").empty();
        $.each(adj, function (i, a) { $("<span class='adj'>").text(a).appendTo("#dcAdj"); });
        $("#dcAdjFila").toggle(adj.length > 0);
        $("#dcApp").off("click").on("click", function () { abrirEnApp(id); return false; });
        $("#marcoCorreo").attr("src", path + "index.php/correos/cuerpo?id=" + id);
        $("#detalleCorreo").show();
        // Al pulsar la fila se muestra el visor; Outlook solo se abre con el botón «Abrir en la aplicación»
        $("#dcAviso").hide();
        if (ev.originalEvent) document.getElementById("detalleCorreo").scrollIntoView({ behavior: "smooth" });
    });
    var ver = (location.search.match(/[?&]ver=(\d+)/) || [])[1];
    var ini = ver ? $(".correo-fila[data-id='" + ver + "']") : $();
    (ini.length ? ini : $(".correo-fila").first()).click();
});
