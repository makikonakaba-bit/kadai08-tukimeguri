<?php
// 部品2の前半：夢を書く画面
require_once 'functions.php';
require_once 'parts.php';
$user_id = require_login();
$feelings = db_conn()->query('SELECT id, name FROM renshu_feelings ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$needs = db_conn()->query('SELECT id, name FROM renshu_needs ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
?>
<?php page_top('今朝の夢'); ?>
  <p><a href="select.php">夢を読み返す</a></p>

  <form method="POST" action="insert.php">
    <p>
      <label for="dream_date">目が覚めた日</label><br>
      <input type="date" id="dream_date" name="dream_date" value="<?= h(date('Y-m-d')) ?>" required>
    </p>
    <p>
      <label for="body">夢</label><br>
      <textarea id="body" name="body" rows="8" cols="40" required></textarea>
      <button type="button" id="voice">音声入力</button>
      <span id="hearing"></span>
      <script src="voice.js" defer></script>
    </p>
    <p>夢の中の気持ち<br>
      <?php foreach ($feelings as $f): ?>
        <label><input type="checkbox" name="feelings[]" value="<?= h($f['id']) ?>"><?= h($f['name']) ?></label>
      <?php endforeach; ?>
    </p>
        <p>大切にしたかったこと<br>
      <?php foreach ($needs as $n): ?>
        <label><input type="checkbox" name="needs[]" value="<?= h($n['id']) ?>"><?= h($n['name']) ?></label>
      <?php endforeach; ?>
    </p>
    <button type="submit">夢を保存</button>
  </form>
<?php page_bottom(); ?>
