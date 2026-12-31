<?php
// 部品2の前半：夢を書く画面
require_once 'functions.php';
require_once 'parts.php';
$user_id = require_login();
$feelings = db_conn()->query('SELECT id, name, category FROM renshu_feelings ORDER BY sort, id')->fetchAll(PDO::FETCH_ASSOC);
$needs = db_conn()->query('SELECT id, name, category FROM renshu_needs ORDER BY sort, id')->fetchAll(PDO::FETCH_ASSOC);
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
    <p>夢の中の気持ち（分類を押すと、言葉が開きます）</p>
    <?php words_picker($feelings, 'feelings') ?>
    <p>大切にしたかったこと（分類を押すと、言葉が開きます）</p>
    <?php words_picker($needs, 'needs') ?>
    <button type="submit">夢を保存</button>
  </form>
<?php page_bottom(); ?>
