<?php
$config = require __DIR__ . '/config.php';

function db_connect()
{
    global $config;

    $conn = mysqli_connect(
        $config['DB_HOST'], 
        $config['DB_USER'], 
        $config['DB_PASS'], 
        $config['DB_NAME']
    );

    if (!$conn) {
        die('Database connection failed: ' . mysqli_connect_error());
    }

    mysqli_set_charset($conn, 'utf8mb4');
    return $conn;
}
