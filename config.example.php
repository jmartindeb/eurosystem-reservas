<?php
// Copiar como config.php FUERA de public_html (ej. /home/eurolatina/archivo-reservas/config.php)
// y dar permisos 600. Nunca subir config.php a un repositorio ni pegarlo en chats.
return [
    // Microsoft Graph (app registrada en Entra ID)
    'tenant_id'     => '6d5b1fd1-b4ac-4d95-ad21-cd28fe06accd',
    'client_id'     => '3c4d9242-f738-4ccb-840f-cbc79262c16c',
    'client_secret' => 'PEGAR-AQUI-EL-SECRETO',

    // OneDrive destino
    'drive_user'    => 'pvinueza@eurolatina.com.ec',
    'base_path'     => 'EUROLATINA/RESERVAS-COTIZACIONES/RESERVAS',
    'subfolder_mail'=> '',   // '' = los .eml van sueltos en la carpeta de la reserva (decisión de Jorge, 2026-12-03)

    // Base de datos de Eurosystem (usuario de SOLO LECTURA recomendado)
    'db_dsn'        => 'mysql:host=localhost;dbname=eurolatina_eurosystem;charset=utf8mb4',
    'db_user'       => 'eurolatina_lectura',
    'db_pass'       => 'PEGAR-AQUI',
    // Crear carpeta para estos formatos (CTZ = cotización, RSV = reserva)
    'formatos'      => ['CTZ', 'RSV', 'CTZ/RSV'],
    // Primera ejecución: null = sólo reservas creadas desde hoy. Un número = desde ese ID.
    // (Las reservas antiguas que reciban correos tendrán su carpeta al llegar el primer correo.)
    'id_inicial'    => null,

    // Buzones a archivar
    'mailboxes'     => [
        'pvinueza@eurolatina.com.ec',
        'aereos@eurolatina.com.ec',
        'reservas@eurolatina.com.ec',
        'jchazi@eurolatina.com.ec',
        'cuenca@eurolatina.com.ec',
    ],
    // Detección del ID en el asunto: ...-E-57882-... / ...-R-57882-...
    'subject_regex' => '/-\s*[ER]\s*-\s*(\d{4,7})\s*-/i',
    // La primera vez, revisar correos desde hace N días
    'mail_dias_iniciales' => 7,

    // Estado local (SQLite) y log
    'state_db'      => __DIR__ . '/estado.sqlite',
    'log_file'      => __DIR__ . '/archivo-reservas.log',
];
