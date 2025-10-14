<?php

/**
 * API para Upload de Vídeos com Classificação e Indexação
 *
 * Recebe um vídeo e um tópico, guarda o ficheiro numa subpasta
 * e atualiza os ficheiros de índice JSON (topics.json e media_index.json).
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
define('UPLOAD_DIR_BASE', __DIR__ . '/videos/');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100 MB
define('TOPICS_JSON_PATH', __DIR__ . '/topics.json');
define('MEDIA_INDEX_JSON_PATH', __DIR__ . '/media_index.json');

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

// 1. Validar e Sanitizar o Tópico
$topicDisplayName = trim($_POST['topic'] ?? 'geral');
if (empty($topicDisplayName)) {
    $topicDisplayName = 'Geral'; // Nome de exibição padrão
}
// Sanitiza o nome do tópico para ser usado como chave e nome de pasta
$topicKey = strtolower($topicDisplayName);
$topicKey = preg_replace('/[^\p{L}\p{N}\s-]/u', '', $topicKey);
$topicKey = preg_replace('/\s+/', '-', $topicKey);

// 2. Criar a pasta de tópico se não existir
$uploadPath = UPLOAD_DIR_BASE . $topicKey . '/';
if (!is_dir($uploadPath)) {
    if (!mkdir($uploadPath, 0755, true)) {
        sendResponse(500, 'Falha ao criar a pasta de tópico no servidor.');
    }
}

// 3. Validar o Upload do Ficheiro
if (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
    sendResponse(400, 'Erro no upload do vídeo. Verifique o tamanho do ficheiro.');
}
$file = $_FILES['video'];

// 4. Validações de Segurança (tamanho e tipo)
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

// 5. Preparar e Mover o Ficheiro
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileId = uniqid('video_', true);
$fileName = $fileId . '.' . $extension;
$destination = $uploadPath . $fileName;

if (!move_uploaded_file($file['tmp_name'], $destination)) {
    sendResponse(500, 'Ocorreu um erro no servidor ao tentar guardar o vídeo.');
}

// 6. Atualizar os Ficheiros de Índice JSON
try {
    // Carregar topics.json
    $allTopics = file_exists(TOPICS_JSON_PATH) ? json_decode(file_get_contents(TOPICS_JSON_PATH), true) : [];
    if (!in_array($topicDisplayName, $allTopics)) {
        $allTopics[] = $topicDisplayName;
        sort($allTopics);
        file_put_contents(TOPICS_JSON_PATH, json_encode($allTopics, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    // Carregar media_index.json
    $mediaIndex = file_exists(MEDIA_INDEX_JSON_PATH) ? json_decode(file_get_contents(MEDIA_INDEX_JSON_PATH), true) : [];
    if (!isset($mediaIndex[$topicKey])) {
        $mediaIndex[$topicKey] = ['displayName' => $topicDisplayName, 'files' => []];
    }

    // Criar a nova entrada para o vídeo
    $newVideoEntry = [
        'id' => $fileId,
        'fileName' => $fileName,
        'path' => 'videos/' . $topicKey . '/' . $fileName,
        'type' => 'video',
        'originalName' => $file['name'],
        'uploadTimestamp' => date('c'), // Formato ISO 8601
        'size' => $file['size']
    ];

    // Adicionar a nova entrada ao índice
    $mediaIndex[$topicKey]['files'][] = $newVideoEntry;

    // Salvar o índice de media atualizado
    file_put_contents(MEDIA_INDEX_JSON_PATH, json_encode($mediaIndex, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
} catch (Exception $e) {
    // Se a indexação falhar, não impede o sucesso do upload, mas regista o erro
    error_log('Falha ao atualizar os ficheiros JSON: ' . $e->getMessage());
}

// 7. Enviar Resposta de Sucesso
sendResponse(200, 'Vídeo enviado e classificado com sucesso!', [
    'fileName' => $fileName,
    'folder' => $topicKey
]);
