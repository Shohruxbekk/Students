<?php
session_start();
include("students.php");
if(isset($_POST['new'])){
    header("Location: newPost.php");
    exit();

}
$userId = $_SESSION['user_id'];
$sql = "SELECT id, title, body, created_at, updated_at from Posts WHERE user_id=$userId";
$result = mysqli_query($conn, $sql);
$post = mysqli_fetch_assoc($result);
if ($post){
    echo "succes";
    
}
else{
    echo "failed";

}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <form action="" method="post">
    <h1>Posts</h1><button name="new" class="bg-[gray] rounded-2xl px-[5px]">new post</button>
    <div class="">
   
   <?php while ($post = mysqli_fetch_assoc($result)) : ?>
    <div>
        <?php if(!empty($post['title'])) : ?>
            <div class="bg-[gray] m-[10px] p-[10px] w-[min-content]"><h1><?=  $post['title']; ?></h1>
            <p><?= $post['body'] ?></p>
        </div>
            <?php endif ?>

    </div>
    <?php endwhile ?>
    </div>
</form>
</body>
</html>