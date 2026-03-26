<?php
session_start();
require 'db.php';
if($_SERVER['REQUEST_METHOD'] == 'POST'){
    $username = $_POST['username'];
    $password = md5($_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM user WHERE
    username = ? AND password = ?");
    $stmt->execute([$username, $password]);

    if($stmt->rowCount() > 0){
        $_SESSION['user'] =$username;
        header("Location: dashboard.php");
        exit();


    }else{
        $error = "Invalid Username or Password";
    }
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
    <?php if (!empty($error)) echo "<p style =
    'color:red'>$error</p>"?>
    <form method="POST">
  <label for="fname">Username:</label><br>
  <input type="text" id="fname" name="fname"><br>
  <label for="lname">Last name:</label><br>
  <input type="text" id="lname" name="lname">
  <button type="">Login</button>
  
</form>
</body>
</html>