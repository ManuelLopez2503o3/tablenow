<?php
// Iniciar sesión en la página web
session_start();

// Configuración del cliente de Google
require_once 'vendor/autoload.php';

// Crear objeto del cliente de Google API para llamar a Google API
$google_client = new Google_Client();

// Establecer el ID del cliente OAuth 2.0
$google_client->setClientId('1088422238457-4gfrs5bgte31kr5013cl7n20lsi6uh3d.apps.googleusercontent.com');

// Establecer la clave secreta del cliente OAuth 2.0
$google_client->setClientSecret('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');

// Establecer la URL de redirección OAuth 2.0
$google_client->setRedirectUri('http://localhost/Tablenow/index.php?correo=232241058@alumnos.utn.edu.mx&id=12');

// Obtener el correo electrónico y el perfil
$google_client->addScope('email');
$google_client->addScope('profile');
?>
