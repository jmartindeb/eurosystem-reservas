# Archivo automático de reservas (Eurosystem → OneDrive)

Dos scripts PHP que se ejecutan con cron en el VPS (cuenta cPanel `eurolatina`):

| Script | Cron | Qué hace |
|---|---|---|
| `crear_carpetas.php` | cada 2 min | Lee las reservas nuevas de `eurolatina_eurosystem.reserva` y crea `RESERVAS/<ID>-AGENCIA` en el OneDrive de pvinueza |
| `archivar_correos.php` | cada 5 min | Revisa los 5 buzones de operaciones, detecta `-E-<ID>-` / `-R-<ID>-` en el asunto y guarda el `.eml` completo (con adjuntos) en `RESERVAS/<ID>-AGENCIA`. Si un correo no trae el ID pero pertenece a un hilo ya archivado, lo asocia a esa reserva. Los duplicados entre buzones se guardan una sola vez. |

## Instalación
1. Crear `/home/eurolatina/archivo-reservas/` (fuera de `public_html`) y subir `lib.php`, `crear_carpetas.php`, `archivar_correos.php`.
2. Copiar `config.example.php` como `config.php`, completar los datos y poner permisos `600`.
3. Crear en cPanel un usuario MySQL de solo lectura (`SELECT` sobre `eurolatina_eurosystem`).
4. Probar a mano en la Terminal: `php crear_carpetas.php` y `php archivar_correos.php`.
5. Añadir los dos cron en cPanel → Trabajos de cron.

## Requisitos en Microsoft 365
- App en Entra ID con permisos de aplicación de Graph `Mail.Read` y `Files.ReadWrite.All` (con consentimiento de administrador).
- Recomendado: limitar `Mail.Read` a los 5 buzones con RBAC para aplicaciones de Exchange Online.

## Estado y logs
- `estado.sqlite`: último ID procesado, correos ya guardados y conversaciones asociadas.
- `archivo-reservas.log`: lo que se ha hecho y los errores.
