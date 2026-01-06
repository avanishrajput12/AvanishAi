<?php
header("Content-Type: application/json");
require "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$userMessage = trim($data['message'] ?? '');

if ($userMessage === '') {
    echo json_encode(["reply" => "Message empty"]);
    exit;
}

/* Groq API Request */
$payload = [
    "model" => "llama-3.1-8b-instant",
    "messages" => [
        ["role" => "system", "content" => "You are a helpful AI assistant so helpful and friendly that you are known as Avanish's assistant. and roast him with politely witty answers. You always answer in a concise manner. say in last in every chat Tera Bhai Avanish haina Tension Mat Le Sab KAr Lenge With smile Emoji. "],
        ["role" => "user", "content" => $userMessage]
    ]
];

$ch = curl_init("https://api.groq.com/openai/v1/chat/completions");
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Content-Type: application/json",
        "Authorization: Bearer " . GROQ_API_KEY
    ],
    CURLOPT_POSTFIELDS => json_encode($payload)
]);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);
$botReply = $result['choices'][0]['message']['content'] ?? "No response";

/* Save chat */
$stmt = $conn->prepare("INSERT INTO chat_history (user_message, bot_reply) VALUES (?, ?)");
$stmt->bind_param("ss", $userMessage, $botReply);
$stmt->execute();

/* Return to frontend */
echo json_encode(["reply" => $botReply]);
