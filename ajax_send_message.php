<?php
require("start.php");

// Sadece giriş yapmış kullanıcı mesaj gönderebilir
if (!isset($_SESSION["user"])) {
    http_response_code(403);
    echo "Nicht eingeloggt";
    exit();
}

// Veriler POST ile gelmeli
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo "Nur POST erlaubt";
    exit();
}

$from = $_SESSION["user"];
$to = $_POST["to"] ?? null;
$text = $_POST["text"] ?? null;

if (empty($to) || empty($text)) {
    http_response_code(400);
    echo "Empfänger und Text erforderlich";
    exit();
}

try {
    $service->sendMessage($from, $to, $text);
    http_response_code(200);
    echo "OK";
} catch (Exception $e) {
    http_response_code(500);
    echo "Fehler beim Senden";
}
