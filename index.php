<?php
// 部品2の前半：夢を書く画面
require_once 'functions.php';
$user_id = require_login();
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="UTF-8"><title>今朝の夢</title></head>
<body>
  <h1>今朝の夢</h1>
  <p><a href="select.php">夢を読み返す</a></p>

  <!-- 「夢を残す」を押すと、中身が insert.php に届く -->
  <form method="POST" action="insert.php">
    <p>
      <label for="dream_date">目が覚めた日</label><br>
      <input type="date" id="dream_date" name="dream_date" value="<?= h(date('Y-m-d')) ?>" required>
    </p>
    <p>
      <label for="body">夢</label><br>
      <textarea id="body" name="body" rows="8" cols="40" required></textarea>
    </p>
    <button type="submit">夢を残す</button>
  </form>
</body>
</html>
