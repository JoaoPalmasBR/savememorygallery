<?php
// A lógica de procurar vídeos na pasta foi removida para otimizar o carregamento.
?>
<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload de Vídeo</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .dashboard {
            max-width: 600px;
            width: 100%;
        }

        .upload-container {
            padding: 30px;
            border-radius: 12px;
            background-color: #fff;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #28a745;
            text-align: center;
        }

        p {
            text-align: center;
            color: #666;
        }

        input[type="file"] {
            display: block;
            margin: 20px auto;
        }

        input[type="submit"] {
            background-color: #28a745;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
        }

        input[type="submit"]:hover {
            background-color: #218838;
        }

        input[type="submit"]:disabled {
            background-color: #aaa;
            cursor: not-allowed;
        }

        /* Estilos para a pré-visualização e progresso */
        #preview {
            margin-top: 20px;
            text-align: center;
        }

        #preview video {
            max-width: 100%;
            border-radius: 8px;
            border: 1px solid #ddd;
        }

        #progress-container {
            width: 100%;
            background-color: #e9ecef;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
            overflow: hidden;
        }

        #progress-bar {
            width: 0%;
            height: 24px;
            background-color: #28a745;
            border-radius: 8px;
            text-align: center;
            line-height: 24px;
            color: white;
            font-size: 12px;
            transition: width 0.3s ease-in-out;
        }

        #status {
            margin-top: 15px;
            font-weight: bold;
            text-align: center;
        }

        .status-success {
            color: #28a745;
        }

        .status-error {
            color: #dc3545;
        }

        #status a {
            color: #007BFF;
            text-decoration: none;
        }

        #status a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="dashboard">
        <div class="upload-container">
            <h1>Upload de Vídeo</h1>
            <p>Selecione um vídeo para enviar (Max: 100 MB).</p>
            <form id="uploadForm" action="apivideo.php" method="post" enctype="multipart/form-data">
                <input type="file" name="video" id="fileInput" required accept="video/*">
                <input type="submit" value="Enviar Vídeo" id="submitButton">
            </form>

            <div id="preview"></div>
            <div id="progress-container">
                <div id="progress-bar">0%</div>
            </div>
            <div id="status"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const uploadForm = document.getElementById('uploadForm');
            const fileInput = document.getElementById('fileInput');
            const submitButton = document.getElementById('submitButton');
            const previewContainer = document.getElementById('preview');
            const progressContainer = document.getElementById('progress-container');
            const progressBar = document.getElementById('progress-bar');
            const statusDiv = document.getElementById('status');

            fileInput.addEventListener('change', () => {
                const file = fileInput.files[0];
                if (file) {
                    const previewUrl = URL.createObjectURL(file);
                    previewContainer.innerHTML = `<p>Pré-visualização:</p><video src="${previewUrl}" controls muted autoplay loop playsinline></video>`;
                } else {
                    previewContainer.innerHTML = '';
                }
            });

            uploadForm.addEventListener('submit', (event) => {
                event.preventDefault();
                const file = fileInput.files[0];
                if (!file) {
                    alert('Por favor, selecione um ficheiro primeiro.');
                    return;
                }

                const formData = new FormData();
                formData.append('video', file);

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
                        // Exibe uma mensagem de sucesso com um link para o vídeo
                        statusDiv.innerHTML = `${response.message} <br> <a href="videos/${response.data.fileName}" target="_blank">Ver o vídeo enviado</a>`;
                        // Limpa o formulário e a pré-visualização após o sucesso
                        uploadForm.reset();
                        previewContainer.innerHTML = '';
                    } else {
                        statusDiv.className = 'status-error';
                        try {
                            const response = JSON.parse(xhr.responseText);
                            statusDiv.textContent = 'Erro: ' + response.message;
                        } catch (e) {
                            statusDiv.textContent = 'Erro: Falha no servidor. Verifique o tamanho do ficheiro e as permissões.';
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