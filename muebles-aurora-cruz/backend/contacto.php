<?php
/**
 * Muebles Aurora Cruz — Formulario de contacto
 * Fase 1: envío básico por correo
 *
 * CONFIGURAR ANTES DE PUBLICAR:
 *   $destinatario — cambiar por el email real de la tienda
 */

header('Content-Type: application/json; charset=utf-8');

// Solo acepta POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Método no permitido.']);
    exit;
}

// ---- Recoger y limpiar datos ----
$nombre   = trim(strip_tags($_POST['nombre']   ?? ''));
$telefono = trim(strip_tags($_POST['telefono'] ?? ''));
$asunto   = trim(strip_tags($_POST['asunto']   ?? ''));
$mensaje  = trim(strip_tags($_POST['mensaje']  ?? ''));

// ---- Validar campos obligatorios ----
if (empty($nombre) || empty($telefono)) {
    echo json_encode(['ok' => false, 'error' => 'Nombre y teléfono son obligatorios.']);
    exit;
}

// Validar formato teléfono (solo dígitos y espacios, 9 dígitos mínimo)
$telefonoLimpio = preg_replace('/\s+/', '', $telefono);
if (!preg_match('/^[0-9]{9,15}$/', $telefonoLimpio)) {
    echo json_encode(['ok' => false, 'error' => 'El teléfono no tiene un formato válido.']);
    exit;
}

// ---- Configuración del correo ----
$destinatario = 'mueblesauroracruz@gmail.com';
$asuntoCorreo = 'Nueva consulta web — Muebles Aurora Cruz';

$cuerpo  = "Nueva consulta recibida desde la web:\n\n";
$cuerpo .= "Nombre:   {$nombre}\n";
$cuerpo .= "Teléfono: {$telefono}\n";
if ($asunto) {
    $cuerpo .= "Interés:  {$asunto}\n";
}
if ($mensaje) {
    $cuerpo .= "\nMensaje:\n{$mensaje}\n";
}
$cuerpo .= "\n---\nEnviado desde la web de Muebles Aurora Cruz";

$cabeceras  = "From: web@muebles-aurora-cruz.com\r\n";
$cabeceras .= "Reply-To: {$nombre} <no-reply@muebles-aurora-cruz.com>\r\n";
$cabeceras .= "X-Mailer: PHP/" . phpversion();

// ---- Enviar ----
$enviado = mail($destinatario, $asuntoCorreo, $cuerpo, $cabeceras);

if ($enviado) {
    echo json_encode(['ok' => true]);
} else {
    echo json_encode(['ok' => false, 'error' => 'Error al enviar. Por favor, llámanos al 666 447 291.']);
}
