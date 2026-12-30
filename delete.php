<?php
require_once 'functions.php';
$user_id = require_login();
$id = (int)($_POST['id'] ?? 0);
$pdo = db_conn();
$stmt = $pdo->prepare('DELETE FROM dreams WHERE id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
header('Location: select.php');