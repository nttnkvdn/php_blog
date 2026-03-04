<?php
require "db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $email=$_POST['email'];
    $password=$_POST['password'];

    $stmt=$pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$email]);
    $user=$stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user_id']=$user['id'];
        $_SESSION['role']=$user['role'];
        header("Location: index.php");
        exit;
    } else $error="Неверные данные";
}

include "header.php";
?>

<h2>Вход</h2>
<form method="post">
<input name="email" required>
<input name="password" type="password" required>
<button>Войти</button>
</form>

<?= $error ?? '' ?>

<?php include "footer.php"; ?>