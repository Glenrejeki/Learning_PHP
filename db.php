<?php
$host = "localhost";
$port = "5432";
$dbname = "learning_php";
$user = "postgres";
$pass = "postgres";

try {
    $pdo = new PDO(
        "pgsql:host=$host;port=$port;dbname=$dbname",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("Koneksi DB gagal: " . $e->getMessage());
}
