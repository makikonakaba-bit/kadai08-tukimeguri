<?php
require_once 'functions.php';

// 受け取って、パスワードを読めない形に変える
$name = trim($_POST['name'] ?? '');
$hash = password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT);

// 名簿に入れる
$pdo = db_conn();
$stmt = $pdo->prepare('INSERT INTO users (name, password, created_at) VALUES (:name, :password, now())');
$stmt->bindValue(':name', $name, PDO::PARAM_STR);
$stmt->bindValue(':password', $hash, PDO::PARAM_STR);
$stmt->execute();

echo h($name) . 'さんを登録しました';