<?php
session_start();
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
    <form action="index.php" method="post">
        <h1>Registering page</h1>
        <input type="text" name="name" placeholder="Enter name">
        <input type="password" name="pass" placeholder="Enter password">
       
        <button name="submit" type="submit">Submit</button>
        <h3>If you have already registered, please login.</h3>
        <button name="login">Login</button>
    </form>
    
</body>
</html>
<?php
include "students.php";
$name = trim($_POST['name']);
$pass = $_POST['pass'];
$_SESSION['name'] = $name;
$_SESSION['pass'] = $pass;
if(isset($_POST["submit"])){
if(empty($name) || empty($pass)){
    echo "Name and password cannot be empty.";
    exit();}
    try {
    
    mysqli_query($conn, $sql);
    echo "$name inserted successfully";
    sleep(2);
    header("Location: login.php");
}

catch (mysqli_sql_exception $e) {
    if ("SELECT * FROM Students WHERE name='$name'") {
     echo "Error: $name already exists";
    
}
 else {
        echo "Error: " . $e->getMessage();
     }}

    $sql = "INSERT INTO Students (name, pass) VALUES ('$name','$pass')";}
    if (isset($_POST['login'])) {
    header("Location: login.php");
    exit();
}



mysqli_close($conn);




?>
