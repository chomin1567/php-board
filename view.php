<?php
require 'db.php'; /* DB 연결 */

/* URL에서 게시글 id 가져옴 */
$id = $_GET['id'];

/* 게시글 내용을 작성자 이름과 같이 가져옴 */
$stmt = $pdo->prepare("SELECT posts.*, users.username FROM posts JOIN users ON posts.author_id = users.id WHERE posts.id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

/* 게시글의 댓글 목록을 작성자 이름과 같이 오래된 순으로 가져오는 형식임 */
$stmt2 = $pdo->prepare("SELECT comments.*, users.username FROM comments JOIN users ON comments.author_id = users.id WHERE comments.post_id = ? ORDER BY comments.created_at ASC");
$stmt2->execute([$id]);
$comments = $stmt2->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title><?= htmlspecialchars($post['title']) ?></title>
</head>
<body>
  <h1><?= htmlspecialchars($post['title']) ?></h1>
  <p>작성자: <?= htmlspecialchars($post['username']) ?></p>
  <p>날짜: <?= $post['created_at'] ?></p>
  <hr>
  <p><?= nl2br(htmlspecialchars($post['content'])) ?></p>
  <a href="edit.php?id=<?= $id ?>">수정</a>
  <a href="delete.php?id=<?= $id ?>">삭제</a>
  <a href="index.php">목록으로</a>

  <h2>댓글</h2>
  <?php foreach ($comments as $comment): ?>
  <p><?= htmlspecialchars($comment['username']) ?>: <?= htmlspecialchars($comment['content']) ?>
    <a href="edit_comment.php?id=<?= $comment['id'] ?>&post_id=<?= $id ?>">수정</a>
    <a href="delete_comment.php?id=<?= $comment['id'] ?>&post_id=<?= $id ?>">삭제</a>
  </p>
  <?php endforeach; ?>

  <form method="POST" action="comment.php">
    <input type="hidden" name="post_id" value="<?= $id ?>">
    <textarea name="content"></textarea>
    <button type="submit">댓글 등록</button>
  </form>
</body>
</html>
