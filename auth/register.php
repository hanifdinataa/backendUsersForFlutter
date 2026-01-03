<?php
header("Access-Control-Allow-Origin: *"); // <- Izinkan semua asal (untuk pengujian)
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header('Content-Type: application/json');
require_once '../config/db.php';

// Ambil data JSON dari Flutter
$data = json_decode(file_get_contents("php://input"), true);

$name     = mysqli_real_escape_string($conn, $data['name']);
$email    = mysqli_real_escape_string($conn, $data['email']);
$password = mysqli_real_escape_string($conn, $data['password']);

// Validasi
if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["success" => false, "message" => "Semua field wajib diisi"]);
    exit;
}

// Cek apakah email sudah terdaftar
$cek = mysqli_query($conn, "SELECT * FROM users WHERE email = '$email'");
if (mysqli_num_rows($cek) > 0) {
    echo json_encode(["success" => false, "message" => "Email sudah terdaftar"]);
    exit;
}

// Hash password & simpan
$hashedPassword = password_hash($password, PASSWORD_BCRYPT);
$query = mysqli_query($conn, "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$hashedPassword')");

if ($query) {
    echo json_encode(["success" => true, "message" => "Registrasi berhasil"]);
} else {
    echo json_encode(["success" => false, "message" => "Registrasi gagal"]);
}
?>
