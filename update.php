<?php
// 部品4の後半：直した内容で、DB の夢を書きかえる係（画面は持たない）
require_once 'functions.php';
$user_id = require_login();

// ① 届いたものを受け取る
$id   = (int)($_POST['id'] ?? 0);
$date = $_POST['dream_date'] ?? '';
$body = trim($_POST['body'] ?? '');

// ② 空なら、書きかえずに止める
if ($id === 0 || $date === '' || $body === '') {
  exit('日付と夢を書いてください。<a href="select.php">一覧へ戻る</a>');
}

// ③ その番号の夢だけを書きかえる
$pdo = db_conn();
$stmt = $pdo->prepare('UPDATE dreams SET dream_date = :dream_date, body = :body WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':dream_date', $date, PDO::PARAM_STR);
$stmt->bindValue(':body',       $body, PDO::PARAM_STR);
$stmt->bindValue(':id',         $id,   PDO::PARAM_INT);
$stmt->execute();

// ④ 読み返す画面へ移る
header('Location: select.php');
exit();