# Complemento de Outlook «Eurosystem Proveedores»

Botón **Asignar proveedor** (al redactar y al leer un correo), para PROVEEDORES-MENSAJES (`archivo-correos/proveedores`).
Hasta el 09-12-2026 era un segundo botón de «Eurosystem Comercial» (versión 1.0.0.1).

- Pone el asunto `PRV-PROVEEDOR-AAAAMMDD-E|R-texto`, con `PROVEEDOR` = nombre del proveedor en el CRM (`proveedor.nombre_proveedor`), en mayúsculas.
- Propone el proveedor por los contactos del correo (`contacto.proveedor_contacto`) o su dominio, y permite buscarlo por nombre o razón social. Solo proveedores activos.
- Los correos de proveedor de una reserva (número de reserva tras E/R) se archivan solo en la reserva: el panel avisa y no deja poner PRV con número de reserva.
- Archivo: SharePoint PRODUCTO › PROVEEDORES › Proveedor, y pestaña **Mensajes** de la ficha del proveedor en el CRM. Solo correos desde el 09-12-2026.
- Piezas: `proveedor.html/.js` (copia de `../outlook-addin-comercial/agencia.*`) y API `../index.php/outlookapi/` (`proveedores`, `proveedores_sugeridos`, `proveedor`).

- Usa la misma app de Entra que los otros complementos («Eurosystem-Outlook») y los ficheros comunes de `../outlook-addin` (estilos, MSAL, `blank.html`).

## Instalación
Centro de administración de Microsoft 365 › Configuración › Aplicaciones integradas › Cargar aplicaciones personalizadas ›
«Proporcionar un vínculo a un archivo de manifiesto»:
`https://eurosystem.eurolatina.travel/Reservas/outlook-addin-proveedores/manifest.xml` · Asignado a toda la organización.
Si cambias el manifiesto, sube `<Version>` y actualízalo allí (Actualizar complemento).
