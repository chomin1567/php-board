<?php
require 'db.php';  /* DB 연결 */

$id = $_GET['id']; /* URL에서 게시글 id 가져옴 */


$stmt = $pdo->prepare("DELETE FROM posts WHERE id=?"); /* 가져온 해당 게시글 삭제함 */
$stmt->execute([$id]);

header('Location: index.php');  /* 삭제 후 게시글 목록으로 이동함 */
exit;
?>
