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
        $("#dcDescargar").attr("href", path + "index.php/correos/descargar?id=" + id);
        $("#marcoCorreo").attr("src", path + "index.php/correos/cuerpo?id=" + id);
        $("#detalleCorreo").show();
        if (ev.originalEvent) document.getElementById("detalleCorreo").scrollIntoView({ behavior: "smooth" });
    });
    $(".correo-fila").first().click();
});
