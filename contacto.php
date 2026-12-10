<?php
// Recibe el formulario de contacto y lo envía por correo a Oregi.
header('Content-Type: application/json; charset=utf-8');

const DESTINO   = 'oregi@oregisl.com';
const REMITENTE = 'web@oregisl.com'; // del propio dominio, para que no acabe en spam

function responder($ok, $codigo = 200)
{
    http_response_code($codigo);
    echo json_encode(array('ok' => $ok));
    exit;
}

function campo($nombre)
{
    return isset($_POST[$nombre]) && is_string($_POST[$nombre]) ? trim($_POST[$nombre]) : '';
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(false, 405);
}

// Campo trampa: una persona no lo ve; si llega relleno es un robot.
if (campo('web') !== '') {
    responder(true);
}

// Sin saltos de línea en nombre y correo: evita inyectar cabeceras.
$nombre  = preg_replace('/[\r\n]+/', ' ', campo('nombre'));
$correo  = campo('email');
$mensaje = campo('mensaje');

if (campo('privacidad') !== '1' || $nombre === '' || $mensaje === '' || strlen($nombre) > 200 || strlen($mensaje) > 10000
    || strlen($correo) > 200 || !filter_var($correo, FILTER_VALIDATE_EMAIL)) {
    responder(false, 422);
}

// Como mucho un envío cada 30 segundos desde la misma conexión.
$marca = sys_get_temp_dir() . '/oregi-form-' . md5(isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '');
if (is_file($marca) && time() - filemtime($marca) < 30) {
    responder(false, 429);
}

$asunto = '=?UTF-8?B?' . base64_encode('Mensaje desde la web: ' . substr($nombre, 0, 60)) . '?=';
$cuerpo = "Nombre: $nombre\nCorreo: $correo\n\n$mensaje\n";
$cabeceras = implode("\r\n", array(
    'From: Web Oregi <' . REMITENTE . '>',
    'Reply-To: ' . $correo,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: base64',
));

if (!mail(DESTINO, $asunto, chunk_split(base64_encode($cuerpo)), $cabeceras, '-f' . REMITENTE)) {
    responder(false, 500);
}

@touch($marca);
responder(true);
