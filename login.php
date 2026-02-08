<?php

session_start();

include "students.php";
$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])){
    $name = trim($_POST['name']);
$pass = trim($_POST['pass']);
if(empty($name) || empty($pass)){
    $error = "Field should not be empty";
}
else{
    $login_sql = "SELECT * FROM Students WHERE name='$name' AND pass='$pass'";
    $result = mysqli_query($conn, $login_sql);
    $row = mysqli_fetch_assoc($result);

    if (mysqli_num_rows($result) > 0) {
        $_SESSION['name']=$name;
        $_SESSION['user_id']=$row['id'];
        header("Location: home.php");
        exit();

    } else {
       $error = "Name or Password is incorrect";
}}}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    
    <form action="" method="post">
    <h1>Login Page</h1>    
    <input type="text" name="name" placeholder="Enter name">
    &nbsp;
        <input type="password" name="pass" placeholder="Enter password">
       <h3><?php echo $error ?></h3>
        <button name="login" type="submit">Submit</button>
        <a href="index.php">Back to Register</a>
        </form>
        
</body>
</html>
