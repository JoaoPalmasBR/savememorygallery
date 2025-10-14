<?php

/**
 * API para Upload de Vídeos
 *
 * Aceita um vídeo via POST, valida o tipo e tamanho, e o salva
 * numa pasta dedicada.
 */

// =================================================================================
// DEPURACAO E LOG DE ERROS
// =================================================================================
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error_log.txt');
error_reporting(E_ALL);

// =================================================================================
// CABECALHOS HTTP E CORS
// =================================================================================
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =================================================================================
// CONFIGURACOES
// =================================================================================
// Salvar vídeos numa subpasta para organização
define('UPLOAD_DIR', __DIR__ . '/videos/');
// ATENÇÃO: Este limite deve ser MENOR OU IGUAL ao 'upload_max_filesize' e 'post_max_size' no seu php.ini
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100 MB

// =================================================================================
// FUNCAO DE RESPOSTA PADRONIZADA
// =================================================================================
function sendResponse($statusCode, $message, $data = null)
{
    http_response_code($statusCode);
    echo json_encode([
        'status' => ($statusCode >= 200 && $statusCode < 300 ? 'success' : 'error'),
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// =================================================================================
// INICIO DA LOGICA DA API
// =================================================================================

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, 'Método não permitido.');
}

// 1. Validar o Upload
if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
    // Pode adicionar um mapa de erros mais detalhado aqui se desejar
    sendResponse(400, 'Erro no upload do vídeo. Verifique o tamanho do ficheiro.');
}

$file = $_FILES['video'];

// 2. Criar a pasta de destino se não existir
if (!is_dir(UPLOAD_DIR)) {
    mkdir(UPLOAD_DIR, 0755, true);
}

// 3. Validações de Segurança
if ($file['size'] > MAX_FILE_SIZE) {
    sendResponse(400, 'O ficheiro de vídeo excede o tamanho máximo de 100 MB.');
}

$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowedMimeTypes = ['video/mp4', 'video/webm', 'video/quicktime'];
if (!in_array($mime, $allowedMimeTypes)) {
    sendResponse(400, 'Tipo de ficheiro de vídeo não permitido. Apenas MP4, WebM e MOV são aceites.');
}

// 4. Mover o Ficheiro
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = uniqid('video_', true) . '.' . $extension;
$destination = UPLOAD_DIR . $filename;

if (move_uploaded_file($file['tmp_name'], $destination)) {
    sendResponse(200, 'Vídeo enviado com sucesso!', ['fileName' => $filename]);
} else {
    sendResponse(500, 'Ocorreu um erro no servidor ao tentar guardar o vídeo.');
}
