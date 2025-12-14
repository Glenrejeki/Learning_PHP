<?php

    if(isset){
        
    }

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
        <?php include 'layout/header.html'; ?>

    <h3>Masuk akun</h3>
    <form  action="login.php" method="post">
        <input type="text" placeholder="Username" name="username">
        <input type="text" placeholder="password" name="password">
        <button type ="submit">Masuk sekarang</button>
    </form>
    <?php include 'layout/footer.html'; ?>

</body>
</html>