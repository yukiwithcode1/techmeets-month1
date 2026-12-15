<?php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'myapp_db');
define('DB_USER', 'root');
define('DB_PASS', 'root');

function getDBConnection() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        die('データベースにつながりませんでした。');
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}
