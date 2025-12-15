<?php
session_start();
require_once "db.php";

$msg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "" || $password === "") {
        $msg = "Username & password wajib diisi!";
    } else {
        try {
            $stmt = $pdo->prepare(
                "INSERT INTO users (username, password, created_at)
                 VALUES (:username, :password, NOW())"
            );
            $stmt->execute([
                ":username" => $username,
                ":password" => password_hash($password, PASSWORD_DEFAULT),
            ]);

            // setelah daftar sukses → ke login
            header("Location: login.php?registered=1");
            exit;

        } catch (PDOException $e) {
            if ($e->getCode() === "23505") {
                $msg = "Username sudah dipakai.";
            } else {
                $msg = "Insert gagal: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Register</title>
</head>
<body>

<?php include 'layout/header.html'; ?>

<h3>Daftar akun</h3>

<?php if ($msg) echo "<p>" . htmlspecialchars($msg) . "</p>"; ?>

<form method="POST">
  <input type="text" placeholder="Username" name="username">
  <input type="password" placeholder="Password" name="password">
  <button type="submit">Daftar sekarang</button>
</form>

<p>Sudah punya akun? <a href="login.php">Login</a></p>

<?php include 'layout/footer.html'; ?>

</body>
</html>
