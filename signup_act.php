<?php
require_once 'functions.php';

// 合言葉がちがうなら、ここで止める
require 'config.php';
if (!hash_equals($aikotoba, trim($_POST['aikotoba'] ?? ''))) {
  exit('合言葉がちがいます。<a href="signup.php">もどる</a>');
}
// 受け取って、パスワードを読めない形に変える
$name = trim($_POST['name'] ?? '');
$hash = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

// 名前が空、またはパスワードが短いなら、ここで止める
if ($name === '' || strlen($_POST['password'] ?? '') < 8) {
  exit('名前と、8文字以上のパスワードを入れてください。<a href="signup.php">もどる</a>');
}

// 名簿に入れる
$pdo = db_conn();
$stmt = $pdo->prepare('INSERT INTO renshu_users (name, password, created_at) VALUES (:name, :password, now())');
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':password', $hash, PDO::PARAM_STR);
try {
  $stmt->execute();
} catch (PDOException $e) {
  exit('登録できませんでした。その名前は、もう使われているかもしれません。<a href="signup.php">もどる</a>');
}

header('Location: login.php');

