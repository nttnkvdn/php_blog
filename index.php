<?php
require "db.php";

$limit=5;
$page=$_GET['page']??1;
$offset=($page-1)*$limit;

$stmt=$pdo->prepare("
SELECT posts.*, users.name
FROM posts
JOIN users ON posts.user_id=users.id
ORDER BY posts.created_at DESC
LIMIT ? OFFSET ?
");

$stmt->bindValue(1,$limit,PDO::PARAM_INT);
$stmt->bindValue(2,$offset,PDO::PARAM_INT);
$stmt->execute();
$posts=$stmt->fetchAll();

include "header.php";
?>

<?php foreach($posts as $post): ?>
<div class="post">
<h2>
<a href="post.php?id=<?= $post['id'] ?>">
<?= htmlspecialchars($post['title']) ?>
</a>
</h2>

<p><?= mb_substr(strip_tags($post['content']),0,200) ?>...</p>
<p>Автор: <?= htmlspecialchars($post['name']) ?></p>
<p><?= $post['created_at'] ?></p>
</div>
<?php endforeach; ?>

<a href="?page=<?= $page-1 ?>">Назад</a>
<a href="?page=<?= $page+1 ?>">Вперед</a>

<?php include "footer.php"; ?>