<?php
require("start.php");

try {
    $data = $service->loadUser("KralX2025");
    echo "<pre>";
    var_dump($data);
    echo "</pre>";
} catch (Exception $e) {
    echo "HATA: " . $e->getMessage();
}
