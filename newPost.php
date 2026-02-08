<?php

session_start();
include "students.php";
$title = $_POST['title'];
$body = $_POST['body'];
$id = $_SESSION["user_id"];
$error = "";
$message = "";


    if(isset($_POST["submit"])){
    
        if(empty($body)){
    $error = "Field should not be empty";

}
else{
$sql = "INSERT INTO Posts (title, body, user_id) VALUES ('$title','$body','$id')";
if (mysqli_query($conn,$sql)){
   $message = "Post published";
   header("Refresh:0");
}}}




?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">
        
        
        <input type="text" name="title">
        <input type="text" name="body" class="min-w-[300px]">
        <input type="submit" name="submit">
    </form>
</body>
</html>