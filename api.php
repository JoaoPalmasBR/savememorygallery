<?php

/**
 * API para Upload, Redimensionamento e Otimização de Imagens
 * Salva os ficheiros na pasta /imagens/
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

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// =================================================================================
// CONFIGURACOES
// =================================================================================
// ALTERAÇÃO: Apontar para a nova pasta 'imagens/'
define('UPLOAD_DIR', __DIR__ . '/imagens/');
define('MAX_FILE_SIZE', 15 * 1024 * 1024);
define('MAX_WIDTH', 1920);
define('IMAGE_QUALITY_JPG', 85);
define('IMAGE_QUALITY_PNG', 6);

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

// NOVO: Verifica se a pasta de upload existe e, se não, tenta criá-la
if (!is_dir(UPLOAD_DIR)) {
    if (!mkdir(UPLOAD_DIR, 0755, true)) {
        sendResponse(500, 'Falha ao criar a pasta de uploads no servidor.');
    }
}

// ... (O resto do seu código permanece exatamente o mesmo) ...

// Lógica para obter dados da imagem (Base64 ou $_FILES)
$imageData = null;
$filename = null;
$mime = null;

$json_input = file_get_contents('php://input');
$input = json_decode($json_input, true);

if (isset($input['image'])) {
    // Processar imagem Base64
    $base64_string = $input['image'];
    $imageData = base64_decode(preg_replace('#^data:image/\w+;base64,#i', '', $base64_string));
    $finfo = finfo_open();
    $mime = finfo_buffer($finfo, $imageData, FILEINFO_MIME_TYPE);
    finfo_close($finfo);

    $ext = explode('/', $mime)[1] ?? 'jpg';
    $filename = uniqid('img_', true) . '.' . $ext;
} elseif (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    // Processar upload de ficheiro tradicional
    $file = $_FILES['imagem'];
    $imageData = file_get_contents($file['tmp_name']);

    // Validação de tipo de ficheiro mais segura
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $filename = uniqid('img_', true) . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
} else {
    sendResponse(400, 'Nenhum arquivo ou dado de imagem foi enviado.');
}

// Validações de Segurança
if (strlen($imageData) > MAX_FILE_SIZE) {
    sendResponse(400, 'O arquivo excede o tamanho máximo permitido.');
}

$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/gif'];
if (!in_array($mime, $allowedMimeTypes)) {
    sendResponse(400, 'Tipo de arquivo inválido. Apenas JPG, PNG e GIF são aceitos.');
}

// Processar e Salvar a Imagem
$destination = UPLOAD_DIR . $filename;
try {
    $sourceImage = imagecreatefromstring($imageData);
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

    if ($success) {
        sendResponse(200, 'Arquivo enviado e processado com sucesso!', ['fileName' => $filename]);
    } else {
        throw new Exception('Erro ao salvar a imagem otimizada.');
    }
} catch (Exception $e) {
    sendResponse(500, 'Erro interno do servidor: ' . $e->getMessage());
}
