<?php
require "db.php";

$data=json_decode(file_get_contents("php://input"),true);

if(!isset($_SESSION['user_id'])) exit;

$pdo->prepare("
INSERT INTO comments(post_id,user_id,content)
VALUES(?,?,?)
")->execute([
$data['post_id'],
$_SESSION['user_id'],
$data['content']
]);

echo json_encode(["success"=>true]);