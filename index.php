<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chat UI</title>

<style>
:root {
    --bg: #0b0f1a;
    --card: #131a2a;
    --bubble: #1c2438;
    --primary: #7c8cff;
    --text: #eaeaff;
    --muted: #9aa4c7;
}

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: system-ui, -apple-system, BlinkMacSystemFont, sans-serif;
}

body {
    background: radial-gradient(circle at top, #121a3a, #070b16);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 10px;
}

.chat-container {
    width: 100%;
    max-width: 420px;
    height: 90vh;
    background: var(--bg);
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

/* Header */
.chat-header {
    padding: 14px;
    display: flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(to right, #0f1430, #0b1024);
    border-bottom: 1px solid #1f2750;
}

.avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #7c8cff, #b07cff);
}

.header-text h4 {
    color: var(--text);
    font-size: 15px;
}

.header-text span {
    font-size: 12px;
    color: var(--muted);
}

/* Messages */
.chat-body {
    flex: 1;
    padding: 16px;
    overflow-y: auto;
}

.message {
    background: var(--bubble);
    padding: 12px 14px;
    border-radius: 14px;
    max-width: 85%;
    margin-bottom: 14px;
    color: var(--text);
    font-size: 14px;
}

.message.bot {
    align-self: flex-start;
}

.message.user {
    align-self: flex-end;
    background: linear-gradient(135deg, #7c8cff, #5f6bff);
}

/* Typing */
.typing {
    font-size: 13px;
    color: var(--muted);
    margin-bottom: 10px;
}

/* Suggestions */
.suggestions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 8px;
}

.suggestion {
    background: var(--card);
    padding: 10px 14px;
    border-radius: 12px;
    font-size: 13px;
    color: var(--text);
    cursor: pointer;
    transition: 0.2s;
}

.suggestion:hover {
    background: #202a52;
}

/* Input */
.chat-input {
    padding: 12px;
    background: var(--card);
    display: flex;
    gap: 10px;
}

.chat-input input {
    flex: 1;
    padding: 12px;
    border-radius: 12px;
    border: none;
    outline: none;
    background: #0e1430;
    color: var(--text);
}

.chat-input button {
    width: 44px;
    border-radius: 12px;
    border: none;
    background: linear-gradient(135deg, #7c8cff, #5f6bff);
    color: white;
    font-size: 18px;
    cursor: pointer;
}

/* Mobile */
@media (max-width: 480px) {
    .chat-container {
        height: 100vh;
        border-radius: 0;
    }
}
</style>
</head>

<body>

<div class="chat-container">

    <div class="chat-header">
        <div class="avatar"></div>
        <div class="header-text">
            <h4>Avanish Rajput ✨</h4>
            <span>Ask me anything</span>
        </div>
</div>
    <div class="chat-body" id="chatBody">
        <div class="message bot">
            Hey there! 👋 I’m Avanish's Assistent.  
            Ask me anything about coding, tech, or my content.  
            What would you like to know?
        </div>

       
    </div>
    <div class="chat-input">
        <input type="text" id="messageInput" placeholder="Type a message..." />
        <button onclick="sendMessage()">➤</button>
    </div>

</div>

<script>
const chatBody = document.getElementById("chatBody");
const input = document.getElementById("messageInput");

function addMessage(text, type) {
    const msg = document.createElement("div");
    msg.className = "message " + type;
    msg.textContent = text;
    chatBody.appendChild(msg);
    chatBody.scrollTop = chatBody.scrollHeight;
}

async function sendMessage(text = null) {
    const msg = text || input.value.trim();
    if (!msg) return;

    addMessage(msg, "user");
    input.value = "";

    const typing = document.createElement("div");
    typing.className = "typing";
    typing.textContent = "Avanish is typing...";
    chatBody.appendChild(typing);

    const res = await fetch("chat.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: msg })
    });

    const data = await res.json();
    typing.remove();
    addMessage(data.reply, "bot");
}


input.addEventListener("keydown", e => {
    if (e.key === "Enter") sendMessage();
});


async function loadHistory() {
    const res = await fetch("history.php");
    const data = await res.json();
    data.forEach(chat => {
        addMessage(chat.user_message, "user");
        addMessage(chat.bot_reply, "bot");
    });
}

loadHistory();
</script>
