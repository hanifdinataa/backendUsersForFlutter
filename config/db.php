<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "users-flutter";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die(json_encode([
        "success" => false,
        "message" => "Koneksi gagal: " . mysqli_connect_error()
    ]));
}
?>
