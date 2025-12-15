<?php
session_start();

// kalau belum login, tendang ke login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$username = $_SESSION["username"] ?? "User";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
</head>
<body>

<?php include 'layout/header.html'; ?>

<h2>Dashboard</h2>
<p>Halo, <b><?= htmlspecialchars($username) ?></b> 👋</p>

<p><a href="logout.php">Logout</a></p>

<?php include 'layout/footer.html'; ?>

</body>
</html>
