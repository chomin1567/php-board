<?php

require 'db.php'; /*DB 연결 */

/* 게시글 목록을 작성자 이름과 함께 최신순으로 가져옴 */
$stmt = $pdo->query("SELECT posts.*, users.username FROM posts JOIN users ON posts.author_id = users.id ORDER BY posts.created_at DESC");
$posts = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>게시판</title>
</head>
<body>
  <h1>게시판</h1>
  <a href="write.php">글쓰기</a>
  <table border="1">
    <tr>
      <th>번호</th>
      <th>제목</th>
      <th>작성자</th>
      <th>날짜</th>
    </tr>
    <?php foreach ($posts as $post): ?>
    <tr>
      <td><?= $post['id'] ?></td>
      <td><a href="view.php?id=<?= $post['id'] ?>"><?= htmlspecialchars($post['title']) ?></a></td>
      <td><?= htmlspecialchars($post['username']) ?></td>
      <td><?= $post['created_at'] ?></td>
    </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
