<?php
require("start.php");

$username = "KralDeluxe";
$password = "12345678";

try {
    $response = $service->login($username, $password);
    echo "<pre>";
    var_dump($response);
    echo "</pre>";
} catch (Exception $e) {
    echo "HATA: " . $e->getMessage();
}
