<?php
require 'db.php'; /* DB 연결 */


/* 글쓰기 폼 제출할 때 (POST를 요청함) */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $author_id = 1;

    /* 게시글 DB에 저장함 */
    $stmt = $pdo->prepare("INSERT INTO posts (title, content, author_id) VALUES (?, ?, ?)");
    $stmt->execute([$title, $content, $author_id]);

    /* 등록 후 게시글 목록으로 이동함 */
    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>글쓰기</title>
</head>
<body>
  <h1>글쓰기</h1>
  <form method="POST">
    <p>제목: <input type="text" name="title"></p>
    <p>내용: <textarea name="content"></textarea></p>
    <button type="submit">등록</button>
  </form>
  <a href="index.php">목록으로</a>
</body>
</html>
