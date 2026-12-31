<?php
require_once 'functions.php';
session_start();

// その名前の人を、名簿からさがす
$pdo = db_conn();
$stmt = $pdo->prepare('SELECT * FROM renshu_users WHERE name = :name');
$stmt->bindValue(':name', trim($_POST['name'] ?? ''), PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// いない、またはパスワードがちがうなら、ここで止める
if ($user === false || !password_verify($_POST['password'] ?? '', $user['password'])) {
  exit('名前かパスワードがちがいます。<a href="login.php">もどる</a>');
}

// 番号札を渡す
session_regenerate_id(true);
$_SESSION['user_id'] = $user['id'];
header('Location: index.php');