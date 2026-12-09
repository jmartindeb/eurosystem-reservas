# Complemento de Outlook "Eurosystem Comercial"

Complemento **aparte** de "Eurosystem Reservas": los correos comerciales y los de reservas tienen asuntos y archivos distintos.

| | Eurosystem Reservas (`../outlook-addin/`) | Eurosystem Comercial (esta carpeta) |
|---|---|---|
| Botón | Asignar reserva | Asignar agencia |
| Asunto | `PREFIJO-AAAAMMDD-E\|R-<nº reserva>-INICIALES-texto` | `COM-AGENCIA-AAAAMMDD-E\|R-texto` (sin nº de reserva; hasta el 31-01-2027 se acepta también sin `COM-`) |
| Archivo | `archivo-reservas` → carpeta de la reserva | `archivo-comercial` → SharePoint COMERCIAL › CLIENTES › REGISTRO-GENERAL › Agencia |
| Para quién | Operaciones | Toda la empresa |

## Asignar proveedor (desde la versión 1.0.0.1)
Segundo botón del mismo complemento, para PROVEEDORES-MENSAJES (`archivo-correos/proveedores`):
- Pone el asunto `PRV-PROVEEDOR-AAAAMMDD-E|R-texto`, con `PROVEEDOR` = nombre del proveedor en el CRM (`proveedor.nombre_proveedor`), en mayúsculas.
- Propone el proveedor por los contactos del correo (`contacto.proveedor_contacto`) o su dominio, y permite buscarlo por nombre o razón social. Solo proveedores activos.
- Los correos de proveedor de una reserva (número de reserva tras E/R) se archivan solo en la reserva: el panel avisa y no deja poner PRV con número de reserva.
- Archivo: SharePoint PRODUCTO › PROVEEDORES › Proveedor, y pestaña **Mensajes** de la ficha del proveedor en el CRM. Solo correos desde el 09-12-2026.
- Piezas: `proveedor.html/.js` (copia de `agencia.*`) y API `../index.php/outlookapi/` (`proveedores`, `proveedores_sugeridos`, `proveedor`).
- Para activarlo: desplegar y, en el Centro de administración de Microsoft 365 › Aplicaciones integradas, **actualizar** "Eurosystem Comercial" con el mismo manifiesto (versión 1.0.0.1).

## Qué hace (Asignar agencia)
- **Asignar agencia**, al redactar y al leer. Propone la agencia por el correo de los contactos (o su dominio) y permite buscarla por nombre comercial. Escribe el asunto `COM-AGENCIA-AAAAMMDD-E|R-texto` con el nombre comercial del CRM.
- En un correo ya recibido o enviado cambia el asunto con Graph. Propone R si viene de fuera y E si lo envió alguien de Eurolatina.
- Si el asunto lleva un número de reserva tras E/R, avisa de que es un correo de Reservas y no deja ponerle un asunto comercial con el número (el archivador comercial lo ignoraría).

## Piezas
| Archivo | Para qué |
|---|---|
| `manifest.xml` | Manifiesto propio (otro Id) que se carga en el Centro de administración de Microsoft 365 |
| `agencia.html/.js` | Panel "Asignar agencia" |
| `commands.html` | FunctionFile obligatorio (sin comandos ni aviso al enviar) |
| `assets/icon-*.png` | Iconos verdes con «C» (Reservas usa azul con «R») |
| Compartido con Reservas | `../outlook-addin/taskpane.css`, `../outlook-addin/vendor/msal…`, `../outlook-addin/blank.html` (redirección MSAL ya registrada), API `../index.php/outlookapi/` (`agencias`, `agencias_sugeridas`, `agencia`) y la app de Entra `Eurosystem-Outlook` |

## Instalación (una vez)
1. Desplegar el repo como siempre y comprobar que abre `https://eurosystem.eurolatina.travel/Reservas/outlook-addin-comercial/manifest.xml`.
2. Centro de administración de Microsoft 365 → Configuración → **Aplicaciones integradas** → Cargar aplicaciones personalizadas → *Complemento de Office* → **Proporcionar vínculo al archivo de manifiesto** → esa URL → **asignar a toda la empresa**.
3. Después, actualizar allí "Eurosystem Reservas" a la versión 1.0.0.5 (ya sin el botón Asignar agencia).
Puede tardar unas horas en aparecer en Outlook.
