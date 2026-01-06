<?php
require "config.php";

$result = $conn->query("SELECT * FROM chat_history ORDER BY id ASC");
$chats = [];

while ($row = $result->fetch_assoc()) {
    $chats[] = $row;
}

echo json_encode($chats);
