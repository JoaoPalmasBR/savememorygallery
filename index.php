<?php
// Lê os tópicos existentes do ficheiro JSON para popular as sugestões no formulário
$topics_file = 'topics.json';
$topics = [];
if (file_exists($topics_file)) {
    $json_content = file_get_contents($topics_file);
    $decoded_topics = json_decode($json_content, true);
    // Garante que o conteúdo do JSON é um array válido antes de o usar
    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded_topics)) {
        $topics = $decoded_topics;
    }
}
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload de Imagem com Classificação</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #E0E0E0;
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            background: linear-gradient(-45deg, #EE7752, #E73C7E, #23A6D5, #23D5AB);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
        }

        @keyframes gradientBG {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .dashboard {
            max-width: 500px;
            width: 90%;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            text-align: center;
        }

        h1 {
            color: #FFFFFF;
            font-size: 2.2em;
            margin-bottom: 15px;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3);
        }

        p {
            color: #CFD8DC;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #E0E0E0;
            font-weight: 500;
            text-align: left;
        }

        #topicInput {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(0, 0, 0, 0.2);
            color: #FFFFFF;
            font-size: 1em;
            box-sizing: border-box;
        }

        input[type="file"] {
            display: block;
            margin: 20px auto;
            color: #E0E0E0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            box-sizing: border-box;
        }

        input[type="file"]::-webkit-file-upload-button {
            background-color: #00BFFF;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background-color: #009ACD;
        }

        input[type="submit"] {
            background-color: #00BFFF;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1.1em;
            width: 100%;
            margin-top: 15px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background-color: #009ACD;
            transform: translateY(-2px);
        }

        input[type="submit"]:disabled {
            background-color: rgba(170, 170, 170, 0.5);
            cursor: not-allowed;
            transform: translateY(0);
        }

        #preview {
            margin-top: 30px;
        }

        #preview img {
            max-width: 100%;
            max-height: 250px;
            border-radius: 10px;
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        #progress-container {
            width: 100%;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            margin-top: 25px;
            height: 25px;
            display: none;
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        #progress-bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, #6DD5ED, #2193B0);
            border-radius: 10px;
            text-align: center;
            line-height: 25px;
            color: white;
            font-size: 0.9em;
            transition: width 0.3s ease-in-out;
            box-shadow: 0 0 5px rgba(0, 191, 255, 0.5);
        }

        #status {
            margin-top: 20px;
            font-weight: bold;
            font-size: 1.1em;
            color: #E0E0E0;
        }

        .status-success {
            color: #8BC34A;
        }

        .status-error {
            color: #EF5350;
        }

        #status a {
            color: #00BFFF;
            text-decoration: none;
            font-weight: normal;
        }

        #status a:hover {
            text-decoration: underline;
        }

        .navigation-link {
            margin-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            padding-top: 20px;
        }

        .navigation-link a {
            color: #E0E0E0;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .navigation-link a:hover {
            color: #FFFFFF;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <h1>Upload de Imagem</h1>
        <p>Classifique as suas imagens para uma melhor organização.</p>
        <form id="uploadForm" action="api.php" method="post" enctype="multipart/form-data">

            <label for="topicInput">Classificar em:</label>
            <input list="topics" name="topic" id="topicInput" placeholder="Escolha ou crie um novo tópico..." required>
            <datalist id="topics">
                <?php foreach ($topics as $topic): ?>
                    <option value="<?= htmlspecialchars($topic) ?>">
                    <?php endforeach; ?>
            </datalist>

            <input type="file" name="imagem" id="fileInput" required accept="image/*">
            <input type="submit" value="Enviar Imagem" id="submitButton">
        </form>

        <div id="preview"></div>
        <div id="progress-container">
            <div id="progress-bar">0%</div>
        </div>
        <div id="status"></div>

        <div class="navigation-link">
            <a href="videos.php">Ir para o Upload de Vídeos &rarr;</a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const uploadForm = document.getElementById('uploadForm');
            const fileInput = document.getElementById('fileInput');
            const topicInput = document.getElementById('topicInput');
            const submitButton = document.getElementById('submitButton');
            const previewContainer = document.getElementById('preview');
            const progressContainer = document.getElementById('progress-container');
            const progressBar = document.getElementById('progress-bar');
            const statusDiv = document.getElementById('status');

            fileInput.addEventListener('change', () => {
                const file = fileInput.files[0];
                if (file) {
                    const previewUrl = URL.createObjectURL(file);
                    previewContainer.innerHTML = `<p style="color: #B0BEC5;">Pré-visualização:</p><img src="${previewUrl}" alt="Pré-visualização">`;
                } else {
                    previewContainer.innerHTML = '';
                }
            });

            uploadForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const file = fileInput.files[0];
                const topic = topicInput.value.trim();

                if (!file || !topic) {
                    alert('Por favor, selecione um ficheiro e defina um tópico.');
                    return;
                }

                const formData = new FormData();
                formData.append('imagem', file);
                formData.append('topic', topic); // Adiciona o tópico ao envio

                const xhr = new XMLHttpRequest();

                xhr.upload.addEventListener('progress', (e) => {
                    if (e.lengthComputable) {
                        const percentComplete = Math.round((e.loaded / e.total) * 100);
                        progressContainer.style.display = 'block';
                        progressBar.style.width = percentComplete + '%';
                        progressBar.textContent = percentComplete + '%';
                    }
                });

                xhr.addEventListener('load', () => {
                    submitButton.disabled = false;
                    progressBar.textContent = 'Concluído!';

                    if (xhr.status === 200) {
                        statusDiv.className = 'status-success';
                        const response = JSON.parse(xhr.responseText);
                        // O link de sucesso agora inclui a pasta do tópico
                        statusDiv.innerHTML = `${response.message} <br> <a href="imagens/${response.data.folder}/${response.data.fileName}" target="_blank">Ver a imagem enviada</a>`;

                        // Limpa o formulário e recarrega a página para atualizar a lista de tópicos
                        uploadForm.reset();
                        previewContainer.innerHTML = '';
                        setTimeout(() => window.location.reload(), 1500); // Recarrega após 1.5s
                    } else {
                        statusDiv.className = 'status-error';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            statusDiv.textContent = 'Erro: ' + response.message;
                        } catch (e) {
                            statusDiv.textContent = 'Erro: Falha no servidor.';
                        }
                    }
                });

                xhr.addEventListener('error', () => {
                    statusDiv.className = 'status-error';
                    statusDiv.textContent = 'Erro de rede. Não foi possível completar o upload.';
                    submitButton.disabled = false;
                });

                xhr.open('POST', uploadForm.action, true);
                statusDiv.textContent = '';
                submitButton.disabled = true;
                xhr.send(formData);
            });
        });
    </script>

</body>

</html>