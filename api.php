<?php

/**
 * API para Upload de Imagens com Classificação e Indexação
 *
 * Recebe uma imagem e um tópico, guarda o ficheiro numa subpasta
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
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
header("Access-Control-Allow-Methods: POST, OPTIONS");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =================================================================================
// CONFIGURACOES
// =================================================================================
define('UPLOAD_DIR_BASE', __DIR__ . '/imagens/');
define('MAX_FILE_SIZE', 15 * 1024 * 1024);
define('MAX_WIDTH', 1920);
define('IMAGE_QUALITY_JPG', 85);
define('IMAGE_QUALITY_PNG', 6);
define('TOPICS_JSON_PATH', __DIR__ . '/topics.json');
define('MEDIA_INDEX_JSON_PATH', __DIR__ . '/media_index.json');

// =================================================================================
// FUNCAO DE RESPOSTA PADRONIZADA
// =================================================================================
function sendResponse($statusCode, $message, $data = null)
{
    header('Content-Type: application/json');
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
$topicDisplayName = trim($_POST['topic'] ?? 'Geral');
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
if (!isset($_FILES['imagem']) || $_FILES['imagem']['error'] !== UPLOAD_ERR_OK) {
    sendResponse(400, 'Erro no upload da imagem.');
}
$file = $_FILES['imagem'];

// 4. Validações de Segurança (tamanho e tipo)
if ($file['size'] > MAX_FILE_SIZE) {
    sendResponse(400, 'O ficheiro excede o tamanho máximo permitido.');
}
$finfo = finfo_open(FILEINFO_MIME_TYPE);
$mime = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($mime, $allowedMimeTypes)) {
    sendResponse(400, 'Tipo de ficheiro inválido. Apenas JPG, PNG e GIF são aceites.');
}

// 5. Preparar dados do ficheiro
$extension = pathinfo($file['name'], PATHINFO_EXTENSION);
$fileId = uniqid('img_', true);
$fileName = $fileId . '.' . $extension;
$destination = $uploadPath . $fileName;

// 6. Processar e Salvar a Imagem
try {
    $sourceImage = imagecreatefromstring(file_get_contents($file['tmp_name']));
    if ($sourceImage === false) throw new Exception('Dados de imagem inválidos.');

    $originalWidth = imagesx($sourceImage);
    $originalHeight = imagesy($sourceImage);
    $finalImage = $sourceImage;

    if ($originalWidth > MAX_WIDTH) {
        $newHeight = (int)($originalHeight * (MAX_WIDTH / $originalWidth));
        $resizedImage = imagecreatetruecolor(MAX_WIDTH, $newHeight);
        if ($mime == 'image/png') {
            imagealphablending($resizedImage, false);
            imagesavealpha($resizedImage, true);
        }
        imagecopyresampled($resizedImage, $sourceImage, 0, 0, 0, 0, MAX_WIDTH, $newHeight, $originalWidth, $originalHeight);
        imagedestroy($sourceImage);
        $finalImage = $resizedImage;
    }

    $success = false;
    switch ($mime) {
        case 'image/jpeg':
            $success = imagejpeg($finalImage, $destination, IMAGE_QUALITY_JPG);
            break;
        case 'image/png':
            $success = imagepng($finalImage, $destination, IMAGE_QUALITY_PNG);
            break;
        case 'image/gif':
            $success = imagegif($finalImage, $destination);
            break;
    }
    imagedestroy($finalImage);

    if (!$success) {
        throw new Exception('Erro ao salvar a imagem otimizada.');
    }
} catch (Exception $e) {
    sendResponse(500, 'Erro interno do servidor: ' . $e->getMessage());
}

// 7. Atualizar os Ficheiros de Índice JSON (APÓS SUCESSO DO UPLOAD)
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

    // Criar a nova entrada para a imagem
    $newImageEntry = [
        'id' => $fileId,
        'fileName' => $fileName,
        'path' => 'imagens/' . $topicKey . '/' . $fileName,
        'type' => 'image',
        'originalName' => $file['name'],
        'uploadTimestamp' => date('c'), // Formato ISO 8601
        'size' => $file['size'],
        'dimensions' => ['width' => $originalWidth, 'height' => $originalHeight]
    ];

    // Adicionar a nova entrada ao início do array (mais recentes primeiro)
    array_unshift($mediaIndex[$topicKey]['files'], $newImageEntry);

    // Salvar o índice de media atualizado
    file_put_contents(MEDIA_INDEX_JSON_PATH, json_encode($mediaIndex, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
} catch (Exception $e) {
    // Se a indexação falhar, não impede o sucesso do upload, mas regista o erro
    error_log('Falha ao atualizar os ficheiros JSON: ' . $e->getMessage());
}

// 8. Enviar Resposta de Sucesso
sendResponse(200, 'Arquivo enviado e classificado com sucesso!', [
    'fileName' => $fileName,
    'folder' => $topicKey
]);
