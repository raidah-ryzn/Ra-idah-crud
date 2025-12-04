<?php
$host = 'localhost';
$db   = 'toko_sejahtera';
$user = 'root';
$password = '';

$koneksi = new PDO("mysql:host=$host;dbname=$db;tokoh_sejahtera", $user, $password);
?>