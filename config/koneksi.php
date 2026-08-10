<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "perpustakaan";
// $port = 3307;

$conn = mysqli_connect(
    $host,
    $user,
    $password,
    $database
    // ,
    // $port
);

if (!$conn) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

// Set charset agar mendukung karakter UTF-8
mysqli_set_charset($conn, "utf8mb4");

?>

