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
        /* Fundo com gradiente animado para o efeito Liquid Glass */
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #E0E0E0;
            /* Texto claro para fundo escuro/gradiente */
            margin: 0;
            padding: 20px;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            overflow: hidden;
            /* Para não ter scroll se o gradiente for muito grande */
            background: linear-gradient(-45deg, #1C3F60, #3C6E71, #9CCC65, #FFC107);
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
            /* Responsividade básica */
            padding: 30px;
            border-radius: 20px;
            /* Bordas mais arredondadas para o efeito */
            background: rgba(255, 255, 255, 0.1);
            /* Fundo translúcido */
            border: 1px solid rgba(255, 255, 255, 0.3);
            /* Borda sutil de vidro */
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            /* Sombra para profundidade */
            backdrop-filter: blur(10px);
            /* Efeito de vidro borrado */
            -webkit-backdrop-filter: blur(10px);
            /* Para compatibilidade com Safari */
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

        input[type="file"] {
            display: block;
            margin: 20px auto;
            color: #E0E0E0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 8px;
            cursor: pointer;
            width: calc(100% - 22px);
            box-sizing: border-box;
        }

        input[type="file"]::-webkit-file-upload-button {
            background-color: #4CAF50;
            /* Verde vibrante */
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="file"]::-webkit-file-upload-button:hover {
            background-color: #388E3C;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            /* Verde vibrante */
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
            background-color: #388E3C;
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

        #preview video {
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
            background: linear-gradient(90deg, #8BC34A, #4CAF50);
            /* Gradiente para o progresso */
            border-radius: 10px;
            text-align: center;
            line-height: 25px;
            color: white;
            font-size: 0.9em;
            transition: width 0.3s ease-in-out;
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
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
            color: #4CAF50;
            /* Cor do link consistente */
            text-decoration: none;
            font-weight: normal;
        }

        #status a:hover {
            text-decoration: underline;
        }

        /* Estilo para o link de navegação */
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
        <h1>Upload de Vídeo</h1>
        <p>Envie os seus vídeos de forma rápida e segura.</p>
        <form id="uploadForm" action="apivideo.php" method="post" enctype="multipart/form-data">
            <input type="file" name="video" id="fileInput" required accept="video/*">
            <input type="submit" value="Enviar Vídeo" id="submitButton">
        </form>

        <div id="preview"></div>
        <div id="progress-container">
            <div id="progress-bar">0%</div>
        </div>
        <div id="status"></div>

        <!-- Link para a página de imagens -->
        <div class="navigation-link">
            <a href="index.php">&larr; Voltar para o Upload de Imagens</a>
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
                    previewContainer.innerHTML = `<p style="color: #B0BEC5;">Pré-visualização:</p><video src="${previewUrl}" controls muted autoplay loop playsinline></video>`;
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
                        statusDiv.innerHTML = `${response.message} <br> <a href="videos/${response.data.fileName}" target="_blank">Ver o vídeo enviado</a>`;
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