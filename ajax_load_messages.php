<?php
require("start.php");

// Oturum kontrolü
if (!isset($_SESSION["user"])) {
    http_response_code(403);
    echo json_encode(["error" => "Nicht eingeloggt"]);
    exit();
}

// Hedef kullanıcı kontrolü
if (!isset($_GET["to"]) || empty($_GET["to"])) {
    http_response_code(400);
    echo json_encode(["error" => "Empfänger fehlt"]);
    exit();
}

$from = $_SESSION["user"];
$to = $_GET["to"];

try {
    $messages = $service->listMessages($from, $to);
    header("Content-Type: application/json");
    echo json_encode($messages);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["error" => "Fehler beim Laden"]);
}
