<?php
require "db.php";
if($_SESSION['role']!=='admin') die("Доступ запрещен");

$posts=$pdo->query("SELECT * FROM posts")->fetchAll();

include "../header.php";
?>

<h2>Управление постами</h2>
<a href="post_form.php">Добавить</a>

<?php foreach($posts as $post): ?>
<p>
<?= $post['title'] ?>
<a href="post_form.php?id=<?= $post['id'] ?>">Редактировать</a>
<a href="delete_post.php?id=<?= $post['id'] ?>">Удалить</a>
</p>
<?php endforeach; ?>

<?php include "../footer.php"; ?>