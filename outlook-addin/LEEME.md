# Complemento de Outlook "Eurosystem Reservas"

Botón **Asignar reserva** al redactar un correo y **aviso al enviar** si el asunto no lleva el código de reserva.
Funciona en Outlook de escritorio (clásico y nuevo), Outlook en la web y Mac.

## Qué hace
- **Asignar reserva:** abre un panel que propone las reservas de los destinatarios (por el correo del contacto de la reserva o, si no, por el dominio de la agencia) y permite buscar por número, agencia, contacto o pasajero. Al elegir una, escribe el asunto con el formato `PREFIJO-AAAAMMDD-E-ID-INICIALES-texto` (por ejemplo `OPERACIONES-20261203-E-57882-PV-GPO x 22`). Si el asunto ya lleva un código, solo cambia la reserva y conserva el texto y los `RE:`.
- **Aviso al enviar:** si el asunto no lleva `-E-ID-` ni `-R-ID-`, Outlook avisa y ofrece el botón **Asignar reserva**. Se puede enviar igualmente (modo *PromptUser*).

## Correos comerciales: complemento aparte
Desde la versión 1.0.0.5 este complemento solo asigna **reservas**. El botón **Asignar agencia** (asunto `AGENCIA-AAAAMMDD-E|R-texto`, archivo en SharePoint COMERCIAL) está en el complemento **Eurosystem Comercial**, carpeta `../outlook-addin-comercial/` (ver su `LEEME.md`).
`agencia.html/.js` siguen aquí solo mientras Outlook tenga cargado el manifiesto 1.0.0.4; se pueden borrar cuando el 1.0.0.5 y Eurosystem Comercial estén instalados.

## Piezas
| Archivo | Para qué |
|---|---|
| `manifest.xml` | Manifiesto que se carga en el Centro de administración de Microsoft 365 |
| `taskpane.html/.js/.css` | Panel "Asignar reserva" |
| `agencia.html/.js` | Panel antiguo "Asignar agencia" (transición; ahora en `../outlook-addin-comercial/`) |
| `commands.html`, `launchevent.js` | Aviso al enviar (Smart Alerts) |
| `vendor/msal-browser-4.30.0.min.js` | Biblioteca de Microsoft para el inicio de sesión (copiada tal cual de npm) |
| `../application/controllers/Outlookapi.php` | API de solo lectura que consulta las reservas |
| `../application/libraries/Entrajwt.php` | Valida los tokens de Microsoft 365 |
| `../application/config/outlook.php` | Tenant, id de la app y opciones (sin secretos) |

## Seguridad
- El panel obtiene un token de Microsoft 365 con la sesión de Outlook de la persona (autenticación anidada, sin contraseñas ni secretos).
- La API solo responde si el token está firmado por Microsoft para el tenant de Eurolatina, para esta app y con el permiso `access_as_user`, y si la persona tiene usuario en Eurosystem (`usuario.correo`). Sin eso devuelve 401/403 y ningún dato.
- La API solo hace `SELECT` con parámetros.

## Instalación (una vez)

### 1. App en Microsoft Entra ID
1. Entra ID → Registros de aplicaciones → **Nuevo registro**: nombre `Eurosystem-Outlook`, *solo cuentas de este directorio*.
2. **Autenticación** → Agregar plataforma → **Aplicación de página única (SPA)** con estas dos URI de redirección:
   - `brk-multihub://eurosystem.eurolatina.travel`
   - `https://eurosystem.eurolatina.travel/Reservas/outlook-addin/blank.html`
3. **Exponer una API** → Agregar el URI de id. de aplicación (`api://<id de cliente>`) → **Agregar un ámbito** `access_as_user` (pueden dar consentimiento: administradores y usuarios).
4. **Permisos de API** → Agregar → Mis API → `Eurosystem-Outlook` → delegado `access_as_user` → **Conceder consentimiento de administrador**.
5. Copiar el *Id. de aplicación (cliente)* en `application/config/outlook.php` (`outlook_client_id`) y en `outlook-addin/taskpane.js` (`clientId`).

### 2. Desplegar en Eurosystem
Igual que el resto del repo (merge en el work-tree de `/home/eurolatina/public_html/eurosystem/Reservas`).
Comprobar que abre `https://eurosystem.eurolatina.travel/Reservas/outlook-addin/manifest.xml`.

### 3. Instalar para el equipo
Centro de administración de Microsoft 365 → Configuración → **Aplicaciones integradas** → Cargar aplicaciones personalizadas →
*Complemento de Office* → **Proporcionar vínculo al archivo de manifiesto**:
`https://eurosystem.eurolatina.travel/Reservas/outlook-addin/manifest.xml` → asignar a las personas de operaciones.
Puede tardar unas horas en aparecer en Outlook.

## Cambios posteriores
- Cambios en `taskpane.*` o `launchevent.js`: basta con desplegar (subir `?v=` en `taskpane.html` para evitar caché).
- Cambios en `manifest.xml`: subir `<Version>` y actualizarlo en Aplicaciones integradas.
