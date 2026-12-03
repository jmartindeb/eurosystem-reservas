/** Enlace de OneDrive que descarga el archivo original (.msg/.eml) en vez de abrir la vista web:
 *  el navegador lo baja con la sesión de Microsoft 365 del usuario y Outlook de escritorio lo abre. */
function urlOutlook(web) {
    if (!web) return "";
    return web + (web.indexOf("?") < 0 ? "?" : "&") + "download=1";
}

function abrirEnOutlook(web) {
    var u = urlOutlook(web);
    if (u) window.open(u, "_blank", "noopener");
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
        $("#dcOutlook").attr("href", urlOutlook(f.data("eml")) || "#").toggle(!!f.data("eml"));
        $("#dcDescargar").attr("href", f.data("eml") || "#").toggle(!!f.data("eml"));
        $("#marcoCorreo").attr("src", path + "index.php/correos/cuerpo?id=" + id);
        $("#detalleCorreo").show();
        if (ev.originalEvent) {
            // Por defecto, al pulsar un correo se abre en Outlook de escritorio (la vista previa queda debajo)
            if (!$(ev.target).closest(".solo-vista").length) abrirEnOutlook(f.data("eml"));
            document.getElementById("detalleCorreo").scrollIntoView({ behavior: "smooth" });
        }
    });
    $(".correo-fila").first().click();
});
