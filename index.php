<?php
// 部品2の前半：夢を書く画面
require_once 'functions.php';
$user_id = require_login();
$feelings = db_conn()->query('SELECT id, name FROM feelings ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="UTF-8"><title>今朝の夢</title></head>
<body>
  <h1>今朝の夢</h1>
  <p><a href="select.php">夢を読み返す</a></p>

  <form method="POST" action="insert.php">
    <p>
      <label for="dream_date">目が覚めた日</label><br>
      <input type="date" id="dream_date" name="dream_date" value="<?= h(date('Y-m-d')) ?>" required>
    </p>
    <p>
      <label for="body">夢</label><br>
      <textarea id="body" name="body" rows="8" cols="40" required></textarea>
    </p>
    <p>夢の中の気持ち<br>
      <?php foreach ($feelings as $f): ?>
        <label><input type="checkbox" name="feelings[]" value="<?= h($f['id']) ?>"><?= h($f['name']) ?></label>
      <?php endforeach; ?>
    </p>
    <button type="submit">夢を残す</button>
  </form>
</body>
</html>