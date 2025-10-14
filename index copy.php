<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teste de Upload para api.php</title>
    <style>
        body {
            font-family: sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }

        .container {
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 8px;
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        input {
            margin-bottom: 10px;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Teste de Upload Direto</h1>
        <form action="api.php" method="post" enctype="multipart/form-data">
            <p>Selecione uma imagem para enviar:</p>
            <input type="file" name="imagem" id="fileToUpload" required>
            <br>
            <input type="submit" value="Enviar Imagem" name="submit">
        </form>
    </div>
</body>

</html>