<?php
require "db.php";

$id=$_GET['id'];

$stmt=$pdo->prepare("
SELECT posts.*, users.name
FROM posts JOIN users ON posts.user_id=users.id
WHERE posts.id=?
");
$stmt->execute([$id]);
$post=$stmt->fetch();

$stmt=$pdo->prepare("
SELECT comments.*, users.name
FROM comments JOIN users ON comments.user_id=users.id
WHERE post_id=? ORDER BY created_at DESC
");
$stmt->execute([$id]);
$comments=$stmt->fetchAll();

include "header.php";
?>

<div class="post">
<h2><?= htmlspecialchars($post['title']) ?></h2>
<p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
</div>

<h3>Комментарии</h3>
<div id="comments">
<?php foreach($comments as $c): ?>
<p><b><?= $c['name'] ?></b>: <?= htmlspecialchars($c['content']) ?></p>
<?php endforeach; ?>
</div>

<?php if(isset($_SESSION['user_id'])): ?>
<form id="commentForm">
<textarea id="commentText"></textarea>
<button>Отправить</button>
</form>
<?php else: ?>
<p>Чтобы оставить комментарий, войдите</p>
<?php endif; ?>

<script>
document.getElementById("commentForm")?.addEventListener("submit",async e=>{
e.preventDefault();
let text=document.getElementById("commentText").value;

await fetch("add_comment.php",{
method:"POST",
headers:{"Content-Type":"application/json"},
body:JSON.stringify({post_id:<?= $id ?>,content:text})
});
location.reload();
});
</script>

<?php include "footer.php"; ?>