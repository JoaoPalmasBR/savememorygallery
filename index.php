<?php
// Encontra todos os ficheiros de imagem na pasta atual
$images = glob("*.{jpg,jpeg,png,gif}", GLOB_BRACE);
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard de Upload</title>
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
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .gallery-item img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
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
            color: #007BFF;
        }

        input[type="file"] {
            display: block;
            margin: 15px 0;
        }

        input[type="submit"] {
            background-color: #007BFF;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        .no-images {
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
            <h1>Dashboard de Upload</h1>
            <p>Selecione uma imagem para enviar para o servidor.</p>
            <form action="api.php" method="post" enctype="multipart/form-data">
                <input type="file" name="imagem" id="fileToUpload" required accept="image/*">
                <input type="submit" value="Enviar Imagem" name="submit">
            </form>
        </div>

        <h2>Imagens Enviadas</h2>
        <div class="gallery">
            <?php if (count($images) > 0): ?>
                <?php foreach ($images as $image): ?>
                    <div class="gallery-item">
                        <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($image) ?>">
                        <p><?= htmlspecialchars($image) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="no-images">Nenhuma imagem foi encontrada.</p>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>