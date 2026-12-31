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
// 自分の夢でなければ、一覧へ戻す
$stmt = $pdo->prepare('SELECT id FROM renshu_dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
if ($stmt->fetch() === false) {
  header('Location: select.php');
  exit();
}
$stmt = $pdo->prepare('UPDATE renshu_dreams SET dream_date = :dream_date, body = :body WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':dream_date', $date, PDO::PARAM_STR);
$stmt->bindValue(':body',       $body, PDO::PARAM_STR);
$stmt->bindValue(':id',         $id,   PDO::PARAM_INT);
$stmt->execute();

// 前の気持ちを全部はずして、選ばれた分だけつなぎなおす
$stmt = $pdo->prepare('DELETE FROM renshu_dream_feelings WHERE dream_id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$stmt = $pdo->prepare('INSERT INTO renshu_dream_feelings (dream_id, feeling_id) VALUES (:id, :feeling_id)');
foreach ($_POST['feelings'] ?? [] as $feeling_id) {
  $stmt->bindValue(':id', $id, PDO::PARAM_INT);
  $stmt->bindValue(':feeling_id', $feeling_id, PDO::PARAM_INT);
  $stmt->execute();
}

// ニーズも、同じようにつなぎなおす
$stmt = $pdo->prepare('DELETE FROM renshu_dream_needs WHERE dream_id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$stmt = $pdo->prepare('INSERT INTO renshu_dream_needs (dream_id, need_id) VALUES (:id, :need_id)');
foreach ($_POST['needs'] ?? [] as $need_id) {
  $stmt->bindValue(':id', $id, PDO::PARAM_INT);
  $stmt->bindValue(':need_id', $need_id, PDO::PARAM_INT);
  $stmt->execute();
}
// ④ 読み返す画面へ移る
header('Location: select.php');
exit();