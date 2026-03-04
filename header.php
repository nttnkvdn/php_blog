
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Блог</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>

<header>
    <h1><a href="/index.php">Мой Блог</a></h1>

    <nav>
        <?php if(isset($_SESSION['user_id'])): ?>
            <a href="/logout.php">Выйти</a>
            <?php if($_SESSION['role']==='admin'): ?>
                <a href="/admin/posts.php">Админ</a>
            <?php endif; ?>
        <?php else: ?>
            <a href="/login.php">Войти</a>
            <a href="/register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<div class="container">