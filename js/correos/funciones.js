/** Descarga el original (.msg/.eml) a través de Eurosystem: Outlook de escritorio lo abre
 *  sin pasar por la web de OneDrive ni pedir inicio de sesión. */
function urlOutlook(id) {
    return id ? path + "index.php/correos/original?id=" + id : "";
}

function abrirEnOutlook(id) {
    var u = urlOutlook(id);
    if (u) window.location.href = u; // es una descarga (attachment): la página no cambia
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
            // Por defecto, al pulsar un correo se abre en Outlook de escritorio (la vista previa queda debajo)
            if (!$(ev.target).closest(".solo-vista").length) abrirEnOutlook(id);
            document.getElementById("detalleCorreo").scrollIntoView({ behavior: "smooth" });
        }
    });
    $(".correo-fila").first().click();
});
