/** Abre el correo en Outlook web (en el buzón de quien lo pulsa), en otra pestaña. */
function urlOutlook(id) {
    return id ? path + "index.php/correos/outlook?id=" + id : "";
}

function abrirEnOutlook(id) {
    var u = urlOutlook(id);
    if (u) window.open(u, "_blank");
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
        $("#dcDescargar").attr("href", f.data("eml") || "#").toggle(!!f.data("eml"));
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
