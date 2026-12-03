/** Abre el correo en Outlook web (en el buzón de quien lo pulsa), en otra pestaña. */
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
        $("#dcOutlook").attr("href", urlOutlook(id));
        $("#dcDescargar").attr("href", urlOneDrive(f.data("eml")) || "#").toggle(!!f.data("eml"));
        $("#marcoCorreo").attr("src", path + "index.php/correos/cuerpo?id=" + id);
        $("#detalleCorreo").show();
        if (ev.originalEvent) {
            // Por defecto, al pulsar un correo se abre en Outlook web (la vista previa queda debajo)
            if (!$(ev.target).closest(".solo-vista").length) abrirEnOutlook(id);
            document.getElementById("detalleCorreo").scrollIntoView({ behavior: "smooth" });
        }
    });
    var ver = (location.search.match(/[?&]ver=(\d+)/) || [])[1];
    var ini = ver ? $(".correo-fila[data-id='" + ver + "']") : $();
    (ini.length ? ini : $(".correo-fila").first()).click();
});
