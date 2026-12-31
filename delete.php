<?php
require_once 'functions.php';
$user_id = require_login();
$id = (int)($_POST['id'] ?? 0);
$pdo = db_conn();
$stmt = $pdo->prepare('DELETE FROM renshu_dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
header('Location: select.php');