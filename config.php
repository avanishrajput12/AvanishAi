<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "chat_app";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed");
}



$env = parse_ini_file(__DIR__ . '/.env');

define('GROQ_API_KEY', $env['GROQ_API_KEY']);
