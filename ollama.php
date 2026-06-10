<?php
header('Content-Type: application/json');
require_once 'config.php';
requireLogin();

$input   = json_decode(file_get_contents('php://input'), true);
$mensaje = trim($input['mensaje'] ?? '');
$system  = $input['system'] ?? '';

if (!$mensaje) {
    echo json_encode(['error' => 'Sin mensaje']); exit;
}

$prompt = $system ? "Sistema: $system\n\nUsuario: $mensaje\n\nAsistente:" : $mensaje;

$ch = curl_init('http://localhost:11434/api/generate');
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => json_encode([
        'model'  => 'llama3.2',
        'prompt' => $prompt,
        'stream' => false
    ]),
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_TIMEOUT        => 60,
]);

$res = curl_exec($ch);
$err = curl_error($ch);
curl_close($ch);

if ($err) {
    echo json_encode(['error' => $err]); exit;
}

$data  = json_decode($res, true);
$reply = $data['response'] ?? '⚠ Sin respuesta del modelo.';

echo json_encode(['reply' => $reply]);