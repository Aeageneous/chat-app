<?php
// Sınıfları otomatik yükle (Model\User gibi)
spl_autoload_register(function($class) {
    include str_replace('\\', '/', $class) . '.php';
});

// Session başlat
session_start();

// Backend bağlantı bilgileri
define('CHAT_SERVER_URL', 'https://online-lectures-cs.thi.de/chat/');

// ✅ Güncel ve doğru Collection ID (senin ekran görüntünden alındı)
define('CHAT_SERVER_ID', '30b2e3cb-7132-4091-9137-e7e56b3dfb8b');
// ✅ Tom kullanıcısına ait admin token (dummy test token)
define('ADMIN_TOKEN', 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJ1c2VyIjoiVG9tIiwiaWF0IjoxNzQ5Mzk3NDg1fQ.YScTHSRUFknGDr6-7sSyoJMQBMl2D5LPNwzXyIBWVJc'); // Tom'un Token'ı

// Backend servisi başlat
$service = new Utils\BackendService(CHAT_SERVER_URL, CHAT_SERVER_ID);
?>
