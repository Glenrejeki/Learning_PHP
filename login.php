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
        $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username");
        $stmt->execute([":username" => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            // simpan session
            $_SESSION["user_id"] = $user["id"];
            $_SESSION["username"] = $user["username"];

            // redirect ke dashboard
            header("Location: dashboard.php");
            exit;
        } else {
            $msg = "Username atau password salah ❌";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login</title>
</head>
<body>

<?php include 'layout/header.html'; ?>

<h3>Masuk akun</h3>

<?php if ($msg) echo "<p>" . htmlspecialchars($msg) . "</p>"; ?>

<form method="post">
  <input type="text" placeholder="Username" name="username">
  <input type="password" placeholder="Password" name="password">
  <button type="submit" name="login">Masuk sekarang</button>
</form>

<p>Belum punya akun? <a href="register.php">Daftar</a></p>

<?php include 'layout/footer.html'; ?>

</body>
</html>
