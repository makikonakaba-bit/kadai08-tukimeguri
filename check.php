<?php
// 部品1がつながったかを確かめるページ（確かめたら消してよい）
require_once 'functions.php';

$pdo = db_conn();                                   // DB につなぐ
$stmt = $pdo->query('SELECT * FROM dreams');        // 夢を全部たのむ
$dreams = $stmt->fetchAll(PDO::FETCH_ASSOC);        // 配列で受け取る
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="UTF-8"><title>部品1の確認</title></head>
<body>
  <h1>つながりました</h1>
  <?php foreach ($dreams as $dream): ?>
    <p><?= h($dream['dream_date']) ?>：<?= h($dream['body']) ?></p>
  <?php endforeach; ?>
</body>
</html>
