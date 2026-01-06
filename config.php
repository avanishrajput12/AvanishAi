<?php
$host = getenv('MYSQLHOST');;
$user = getenv('MYSQLUSER');
$pass = getenv('MYSQLPASSWORD');
$db   = getenv('MYSQL_DATABASE');

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("DB Connection failed");
}



$env = parse_ini_file(__DIR__ . '/.env');

define('GROQ_API_KEY', $env['GROQ_API_KEY']);
