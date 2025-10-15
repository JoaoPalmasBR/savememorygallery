# 📂 Sistema de Upload de Mídia com PHP

Uma solução moderna e modular para upload de imagens e vídeos, construída com PHP puro e JavaScript, com foco numa experiência de utilizador fluida e numa organização inteligente de ficheiros.

## ✨ Funcionalidades Principais

Este projeto oferece uma interface de gestão de média robusta com as seguintes funcionalidades:

- 📤 Upload Assíncrono (AJAX): Envie ficheiros sem nunca recarregar a página.

- 🖼️ Módulos Dedicados: Interfaces separadas e otimizadas para imagens (index.php) e vídeos (videos.php).

- 👁️ Pré-visualização Instantânea: Veja o ficheiro selecionado antes de o enviar.

- 📊 Barra de Progresso em Tempo Real: Acompanhe o progresso de uploads grandes.

- 🎨 Estilo Moderno "Liquid Glass": Uma interface elegante com efeito de vidro translúcido e fundos animados.

- 🗂️ Classificação por Tópicos: Organize os seus ficheiros em categorias. Pode selecionar um tópico existente ou criar um novo dinamicamente.

- 🤖 Indexação Automática com JSON: Cada upload atualiza um índice (media_index.json) e uma lista de tópicos (topics.json), criando uma "base de dados" leve e eficiente para futuras consultas.

- ⚙️ Processamento de Imagens no Backend: As imagens são automaticamente redimensionadas e otimizadas para a web.

## 🚀 Tecnologias Utilizadas

- Backend: PHP (sem frameworks)
- Frontend: HTML5, CSS3, JavaScript (Vanilla JS, XMLHttpRequest)
- Armazenamento de Dados: Sistema de Ficheiros com indexação via JSON

## 🔧 Configuração e Instalação

Para executar este projeto localmente ou num servidor, siga estes passos:

### Requisitos do Servidor:

- Um servidor web (Apache, Nginx, etc.).
- PHP 7.4 ou superior.
- Extensão GD do PHP ativada (essencial para o processamento de imagens).

### Passo a passo

- Clonar ou Descarregar:
  - Coloque todos os ficheiros do projeto na pasta raiz do seu servidor (ex: htdocs para o XAMPP ou www para o WAMP).
- Criar Pastas e Ficheiros:

Na raiz do projeto, crie as seguintes pastas:

    imagens/
    videos/

Crie os seguintes ficheiros JSON na raiz:

    topics.json
    media_index.json

Definir Permissões (Muito Importante):

O servidor web precisa de ter permissão de escrita nas seguintes pastas e ficheiros:
`imagens/`
`videos/`
`topics.json`
`media_index.json`

Em sistemas Linux/macOS, pode usar o comando:
`bash
    chmod -R 775 [nome_da_pasta] ou chmod 664 [nome_do_ficheiro].
    `

Configurar Limites de Upload (php.ini):

Para uploads de vídeo, é crucial verificar e aumentar os limites no seu ficheiro php.ini:

    `upload_max_filesize = 100M`
    `post_max_size = 100M`


Após alterar, reinicie o seu servidor web.

- Acesse à Aplicação:
- Abra o seu navegador e aceda a http://localhost/seu-projeto/index.php para o módulo de imagens ou http://localhost/seu-projeto/videos.php para o módulo de vídeos.

## 📁 Estrutura de Arquivos

```plaintext
├── 📁 imagens/
│ └── 📁 [topico-sanitizado]/
│ └── 🖼️ [imagem-gerada].jpg
├── 📁 videos/
│ └── 📁 [topico-sanitizado]/
│ └── 📹 [video-gerado].mp4
├── 📜 api.php # Backend para processar uploads de imagens
├── 📜 apivideo.php # Backend para processar uploads de vídeos
├── 📜 index.php # Frontend para upload de imagens
├── 📜 videos.php # Frontend para upload de vídeos
├── 📜 media_index.json # "Base de dados" principal, indexa todos os ficheiros
├── 📜 topics.json # Lista simples de todos os tópicos criados
└── 📜 README.md # Esta documentação
```
