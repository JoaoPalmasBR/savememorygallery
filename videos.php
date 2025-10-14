<?php
// Define a pasta onde os vídeos estão guardados
$video_dir = __DIR__ . '/videos/';
$videos = [];
// Verifica se a pasta existe antes de tentar ler
if (is_dir($video_dir)) {
    // Encontra todos os ficheiros de vídeo na pasta
    $videos = glob($video_dir . "*.{mp4,webm,mov}", GLOB_BRACE);
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Vídeos</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .dashboard {
            max-width: 1200px;
            margin: 0 auto;
        }

        .upload-container {
            padding: 25px;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
            margin-bottom: 30px;
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }

        .gallery-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .gallery-item video {
            width: 100%;
            height: auto;
            display: block;
            background-color: #000;
        }

        .gallery-item p {
            font-size: 12px;
            padding: 10px;
            margin: 0;
            word-wrap: break-word;
            background-color: #f8f9fa;
        }

        h1,
        h2 {
            color: #28a745;
        }

        input[type="file"] {
            display: block;
            margin: 15px 0;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        .no-videos {
            text-align: center;
            padding: 50px;
            background-color: #fff;
            border-radius: 8px;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <div class="upload-container">
            <h1>Dashboard de Vídeos</h1>
            <p>Selecione um vídeo para enviar para o servidor (Max: 100 MB).</p>
            <form action="apivideo.php" method="post" enctype="multipart/form-data">
                <input type="file" name="video" id="fileToUpload" required accept="video/*">
                <input type="submit" value="Enviar Vídeo" name="submit">
            </form>
        </div>

        <h2>Vídeos Enviados</h2>
        <div class="gallery">
            <?php if (count($videos) > 0): ?>
                <?php foreach ($videos as $video): ?>
                    <div class="gallery-item">
                        <video controls>
                            <source src="<?= 'videos/' . htmlspecialchars(basename($video)) ?>" type="video/<?= htmlspecialchars(pathinfo($video, PATHINFO_EXTENSION)) ?>">
                            O seu navegador não suporta a tag de vídeo.
                        </video>
                        <p><?= htmlspecialchars(basename($video)) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-videos">Nenhum vídeo foi encontrado.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>