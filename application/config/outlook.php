<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Complemento de Outlook "Eurosystem Reservas" (carpeta outlook-addin/).
 * Aquí no hay secretos: el complemento es un cliente público y la API solo valida
 * tokens firmados por Microsoft Entra ID para este tenant y esta app.
 */

// Tenant de Eurolatina en Microsoft 365
$config['outlook_tenant_id'] = '6d5b1fd1-b4ac-4d95-ad21-cd28fe06accd';

// App de Entra del complemento ("Eurosystem-Outlook"): id de aplicación (cliente)
$config['outlook_client_id'] = '57e23a72-4c47-4f88-afa7-7d5cdaaf3208';

// Permiso delegado que expone la app y que pide el complemento
$config['outlook_scope'] = 'access_as_user';

// Solo pueden usar la API las personas que tienen usuario en Eurosystem
// (se busca su correo de Microsoft 365 en usuario.correo).
$config['outlook_require_usuario'] = TRUE;

// Buzones que no tienen usuario propio en Eurosystem y usan el de otra persona
// (correo de Microsoft 365 => correo del usuario de Eurosystem). Decisión de Jorge, 2026-12-03.
$config['outlook_alias_correo'] = array(
    'cuenca@eurolatina.com.ec' => 'jchazi@eurolatina.com.ec',
);

// Dominios propios o genéricos que no sirven para adivinar la agencia por el correo
$config['outlook_dominios_ignorados'] = array(
    'eurolatina.com.ec', 'eurolatina.travel',
    'gmail.com', 'hotmail.com', 'hotmail.es', 'outlook.com', 'outlook.es', 'live.com',
    'yahoo.com', 'yahoo.es', 'icloud.com', 'me.com', 'msn.com',
);
