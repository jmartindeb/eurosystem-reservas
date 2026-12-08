/*
 * Aviso al enviar (Smart Alerts) del complemento "Eurosystem Reservas".
 * Si el asunto no lleva el código de reserva (-E-57882- o -R-57882-), Outlook muestra un aviso
 * con el botón "Asignar reserva", que abre el panel. La persona puede enviar igualmente.
 *
 * Este archivo lo ejecuta también Outlook clásico de Windows, que no admite import ni
 * Office.onReady: se escribe en JavaScript sencillo (ES5).
 */
var CODIGO_RESERVA = /-\s*[ER]\s*-\s*(\d{4,7})\s*-/i;

// Cuentas que envían sin aviso aunque el asunto no lleve número de reserva
// (escriben muchos correos que no son de reservas). En minúsculas.
var SIN_AVISO = ["jmartin@eurolatina.com.ec"];

function cuentaSinAviso() {
  try {
    var correo = (Office.context.mailbox.userProfile.emailAddress || "").toLowerCase();
    for (var i = 0; i < SIN_AVISO.length; i++) {
      if (SIN_AVISO[i] === correo) { return true; }
    }
  } catch (e) { /* sin perfil: se avisa como siempre */ }
  return false;
}

function onMessageSendHandler(event) {
  if (cuentaSinAviso()) {
    event.completed({ allowEvent: true });
    return;
  }
  Office.context.mailbox.item.subject.getAsync({ asyncContext: event }, function (resultado) {
    var ev = resultado.asyncContext;
    if (resultado.status !== Office.AsyncResultStatus.Succeeded) {
      // Si no se puede leer el asunto, no bloqueamos el envío.
      ev.completed({ allowEvent: true });
      return;
    }
    var asunto = resultado.value || "";
    if (CODIGO_RESERVA.test(asunto)) {
      ev.completed({ allowEvent: true });
      return;
    }
    ev.completed({
      allowEvent: false,
      errorMessage: "El asunto no lleva el número de reserva (por ejemplo -E-57882-), así que este correo no se archivará en Eurosystem. Pulsa «Asignar reserva» para elegirla, o envíalo igualmente si no es de una reserva.",
      errorMessageMarkdown: "El asunto no lleva el **número de reserva** (por ejemplo `-E-57882-`), así que este correo **no se archivará** en Eurosystem.\n\nPulsa **Asignar reserva** para elegirla, o envíalo igualmente si no es de una reserva.",
      cancelLabel: "Asignar reserva",
      commandId: "msgComposeOpenPaneButton"
    });
  });
}

Office.actions.associate("onMessageSendHandler", onMessageSendHandler);
