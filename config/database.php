<?php
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root'); // Ganti dengan username database Anda
define('DB_PASSWORD', 'Beetle1110');   // Ganti dengan password database Anda
define('DB_NAME', 'decarbonizing');

// Mencoba terhubung ke database MySQL
$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Periksa koneksi
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}
?>