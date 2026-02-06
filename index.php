<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chatbot Widget Demo</title>
    <!-- Widget CSS -->
    <link rel="stylesheet" href="assets/css/widget.css?v=<?php echo time(); ?>">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fce4ec;
            /* Soft Pink background for contrast */
            margin: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <div class="container">
        <h1>Bienvenido a Mi Sitio Web</h1>
        <p>Haz clic en el botón flotante de la esquina inferior derecha para chatear.</p>
    </div>

    <!-- Chat Widget HTML Structure -->
    <button id="chat-widget-btn" class="chat-widget-btn">💬</button>

    <div id="chat-window" class="chat-window">
        <div class="chat-header">
            <h3>Asistente Virtual</h3>
            <button id="chat-close-btn" class="close-btn">&times;</button>
        </div>
        <div id="chat-messages" class="chat-messages">
            <div class="message bot">Hola, soy tu asistente virtual. ¿En qué puedo ayudarte?</div>
            <div id="typing-indicator" class="typing-indicator">
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
                <span class="typing-dot"></span>
            </div>
        </div>
        <div class="chat-input-area">
            <input type="text" id="chat-input" placeholder="Escribe tu mensaje...">
            <button id="chat-send-btn" class="chat-send-btn">➤</button>
        </div>
    </div>

    <!-- Widget JS -->
    <script src="assets/js/widget.js?v=<?php echo time(); ?>"></script>
</body>

</html>