document.addEventListener('DOMContentLoaded', () => {
    const chatBtn = document.getElementById('chat-widget-btn');
    const chatWindow = document.getElementById('chat-window');
    const closeBtn = document.getElementById('chat-close-btn');
    const sendBtn = document.getElementById('chat-send-btn');
    const userInput = document.getElementById('chat-input');
    const messagesContainer = document.getElementById('chat-messages');
    const typingIndicator = document.getElementById('typing-indicator');

    // Toggle Chat Window
    function toggleChat() {
        chatWindow.classList.toggle('open');
        if (chatWindow.classList.contains('open')) {
            userInput.focus();
        }
    }

    chatBtn.addEventListener('click', toggleChat);
    closeBtn.addEventListener('click', toggleChat);

    // Send Message
    function sendMessage() {
        const text = userInput.value.trim();
        if (!text) return;

        // Add User Message
        appendMessage(text, 'user');
        userInput.value = '';

        // Show Typing Indicator
        showTyping(true);

        // Fetch Response
        fetch('api/chat.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ message: text })
        })
            .then(res => res.json())
            .then(data => {
                showTyping(false);
                if (data.status === 'success') {
                    appendMessage(data.response, 'bot');
                } else {
                    appendMessage('Error algo salió mal.', 'bot');
                }
            })
            .catch(err => {
                showTyping(false);
                console.error('Error:', err);
                appendMessage('Lo siento, hubo un error de conexión.', 'bot');
            });
    }

    sendBtn.addEventListener('click', sendMessage);
    userInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') sendMessage();
    });

    // Append Message to UI
    function appendMessage(text, sender) {
        const div = document.createElement('div');
        div.classList.add('message', sender);
        div.textContent = text;
        messagesContainer.appendChild(div);
        scrollToBottom();
    }

    // Scroll to Bottom
    function scrollToBottom() {
        messagesContainer.scrollTop = messagesContainer.scrollHeight;
    }

    // Typing Indicator Control
    function showTyping(show) {
        if (show) {
            typingIndicator.style.display = 'block';
            messagesContainer.appendChild(typingIndicator);
            scrollToBottom();
        } else {
            typingIndicator.style.display = 'none';
        }
    }
});
