<?php
// CONFIGURA ESTOS VALORES CON TUS DATOS REALES
$BOT_TOKEN = "8481666522:AAH7z82wr3jeYPOR30tAY76w1Qg-BtNtlFQ";
$CHANNEL_ID = "-4887504972";
$API_SECRET = "pongo_2025";

// Headers para CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Content-Type: application/json');

// Manejar preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Solo POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
    exit();
}

// Obtener datos JSON
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'No se recibieron datos JSON']);
    exit();
}

// Validar clave secreta
if (!isset($input['secret']) || $input['secret'] !== $API_SECRET) {
    http_response_code(403);
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit();
}

// SOLO ENVIAR EL CONTENIDO - SIN CAMPOS ADICIONALES
$messageText = "​✅​OCCIDENTE\n\n";
$messageText .= $input['contenido'];

// ENVÍO A TELEGRAM
$telegramUrl = "https://api.telegram.org/bot{$BOT_TOKEN}/sendMessage";
$postData = [
    'chat_id' => $CHANNEL_ID,
    'text' => $messageText
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $telegramUrl);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

$response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curl_error = curl_error($ch);
curl_close($ch);

// Verificar resultado
if ($response === false) {
    echo json_encode([
        'success' => false, 
        'error' => 'Error de conexión: ' . $curl_error
    ]);
} else {
    $telegramResponse = json_decode($response, true);
    
    if ($telegramResponse && $telegramResponse['ok']) {
        echo json_encode([
            'success' => true, 
            'message_id' => $telegramResponse['result']['message_id']
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'error' => 'Error Telegram: ' . ($telegramResponse['description'] ?? 'Unknown')
        ]);
    }
}
?>