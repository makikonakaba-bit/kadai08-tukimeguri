<?php
// 部品2の後半：届いた夢を DB に入れる係（画面は持たない）
require_once 'functions.php';
$user_id = require_login();

// ① 届いたものを受け取る（かっこの中は、index.php の name と同じ名前）
$date = $_POST['dream_date'] ?? '';
$body = trim($_POST['body'] ?? '');

// ② 空なら、入れずに止める
if ($date === '' || $body === '') {
  exit('日付と夢を書いてください。<a href="index.php">書く画面へ戻る</a>');
}

// ③ DB につなぐ
$pdo = db_conn();

// ④ 夢を入れる（:dream_date と :body は、あとから中身を入れる「空席」）
$stmt = $pdo->prepare(
  'INSERT INTO renshu_dreams (user_id, dream_date, body, created_at)
   VALUES (:user_id, :dream_date, :body, now())'
);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':dream_date', $date, PDO::PARAM_STR);
$stmt->bindValue(':body',       $body, PDO::PARAM_STR);
$stmt->execute();

// 選んだ気持ちの数だけ、夢と気持ちをつなぐ
$dream_id = $pdo->lastInsertId();
$stmt = $pdo->prepare('INSERT INTO renshu_dream_feelings (dream_id, feeling_id) VALUES (:dream_id, :feeling_id)');
foreach ($_POST['feelings'] ?? [] as $feeling_id) {
  $stmt->bindValue(':dream_id',   $dream_id,   PDO::PARAM_INT);
  $stmt->bindValue(':feeling_id', $feeling_id, PDO::PARAM_INT);
  $stmt->execute();
}
// 選んだニーズも、同じようにつなぐ
$stmt = $pdo->prepare('INSERT INTO renshu_dream_needs (dream_id, need_id) VALUES (:dream_id, :need_id)');
foreach ($_POST['needs'] ?? [] as $need_id) {
  $stmt->bindValue(':dream_id', $dream_id, PDO::PARAM_INT);
  $stmt->bindValue(':need_id',  $need_id,  PDO::PARAM_INT);
  $stmt->execute();
}
// ⑤ 読み返す画面へ移る
header('Location: select.php');
exit();
