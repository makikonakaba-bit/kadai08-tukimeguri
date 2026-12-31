<?php
// 部品10：ふりかえりのあとに書いた、自分のことばを残す係（画面は持たない）
require_once 'functions.php';
$user_id = require_login();

$stmt = db_conn()->prepare('UPDATE renshu_dreams SET own = :own WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':own', trim($_POST['own'] ?? ''), PDO::PARAM_STR);
$stmt->bindValue(':id', (int)($_POST['id'] ?? 0), PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();

header('Location: select.php');
exit();