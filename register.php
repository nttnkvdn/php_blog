<?php
require "db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){

    $name=trim($_POST['name']);
    $email=trim($_POST['email']);
    $password=$_POST['password'];
    $confirm=$_POST['confirm'];

    if(strlen($password)<6) $error="Пароль минимум 6 символов";
    elseif($password!==$confirm) $error="Пароли не совпадают";

    $stmt=$pdo->prepare("SELECT id FROM users WHERE email=?");
    $stmt->execute([$email]);
    if($stmt->fetch()) $error="Email уже используется";

    if(!isset($error)){
        $hash=password_hash($password,PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)")
            ->execute([$name,$email,$hash]);
        header("Location: login.php");
        exit;
    }
}

include "header.php";
?>

<h2>Регистрация</h2>
<form method="post">
<input name="name" placeholder="Имя" required>
<input name="email" type="email" placeholder="Email" required>
<input name="password" type="password" placeholder="Пароль" required>
<input name="confirm" type="password" placeholder="Подтверждение" required>
<button>Зарегистрироваться</button>
</form>

<?= $error ?? '' ?>

<?php include "footer.php"; ?>