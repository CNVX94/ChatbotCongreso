# Widget de Chat Flotante (PHP + JS Vanilla)

Este proyecto implementa un widget de chat simple y ligero para sitios web. Utiliza PHP puro en el backend para procesar respuestas basadas en preguntas frecuentes (FAQs) y JavaScript vanilla en el frontend para la interfaz de usuario.

## Arquitectura

El sistema sigue una arquitectura cliente-servidor clásica pero simplificada:

1.  **Frontend (Cliente)**:
    -   **HTML/CSS**: Renderiza el botón flotante y la ventana de chat.
    -   **JavaScript**: Maneja los eventos del usuario (clics, escribir), muestra los mensajes en el DOM y se comunica con el servidor mediante `fetch` (AJAX).
2.  **Backend (Servidor)**:
    -   **API Endpoint (`api/chat.php`)**: Recibe las peticiones POST con el mensaje del usuario.
    -   **Lógica del Bot (`src/BotLogic.php`)**: Normaliza el texto (quita acentos, minúsculas) y busca coincidencias de palabras clave en la lista de FAQs.
    -   **Datos (`config/faqs.php`)**: Almacena las preguntas y respuestas en un array PHP simple.

## Estructura de Carpetas

```
ChatbotAntigravity/
│
├── api/
│   └── chat.php          # Endpoint que recibe los mensajes
│
├── assets/
│   ├── css/
│   │   └── widget.css    # Estilos del widget
│   └── js/
│       └── widget.js     # Lógica frontend
│
├── config/
│   └── faqs.php          # Base de datos de FAQs (Array PHP)
│
├── src/
│   └── BotLogic.php      # Clase con la lógica de emparejamiento
│
└── index.php             # Página de demostración
```

## Uso

1.  **Instalación**: Copia la carpeta del proyecto a tu servidor web (XAMPP, Apache, Nginx).
2.  **Personalización**: Edita `config/faqs.php` para agregar tus propias preguntas y respuestas.
3.  **Integración**: Para usarlo en otro sitio, asegúrate de incluir el CSS y el JS, y copiar la estructura HTML del widget que se encuentra en `index.php`.

## Extensibilidad

-   **Agregar LLM**: Modifica `src/BotLogic.php` para llamar a una API de OpenAI o similar si no encuentra respuesta en las FAQs.
-   **Base de Datos**: Cambia `config/faqs.php` por una consulta a MySQL si la lista de preguntas crece mucho.
