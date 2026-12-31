<?php
// 部品4の前半：夢を1つ、直せる形で出す画面
require_once 'functions.php';
$user_id = require_login();

// ① URL の ?id=2 から、夢の番号を受け取る
$id = (int)($_GET['id'] ?? 0);

// ② その番号の夢を、1つだけ取り出す
$pdo = db_conn();
$stmt = $pdo->prepare('SELECT * FROM dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$dream = $stmt->fetch(PDO::FETCH_ASSOC);

// ③ その番号の夢がなければ、一覧へ戻す
if ($dream === false) {
  header('Location: select.php');
  exit();
}
// 気持ちの一覧と、この夢に付いている気持ちの番号
$feelings = $pdo->query('SELECT id, name FROM feelings ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);
$stmt = $pdo->prepare('SELECT feeling_id FROM dream_feelings WHERE dream_id = :id');
$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$checked = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="UTF-8"><title>夢を直す</title></head>
<body>
  <h1>夢を直す</h1>

  <form method="POST" action="update.php">
    <!-- ④ どの夢を直すのか、番号も一緒に送る（画面には見えない） -->
    <input type="hidden" name="id" value="<?= h($dream['id']) ?>">
    <p>
      <label for="dream_date">目が覚めた日</label><br>
      <input type="date" id="dream_date" name="dream_date" value="<?= h($dream['dream_date']) ?>" required>
    </p>
    <p>
      <label for="body">夢</label><br>
      <textarea id="body" name="body" rows="8" cols="40" required><?= h($dream['body']) ?></textarea>
    </p>
        <p>夢の中の気持ち<br>
      <?php foreach ($feelings as $f): ?>
        <label><input type="checkbox" name="feelings[]" value="<?= h($f['id']) ?>"<?= in_array($f['id'], $checked) ? ' checked' : '' ?>><?= h($f['name']) ?></label>
      <?php endforeach; ?>
    </p>
    <button type="submit">直した内容で残す</button>
  </form>
  <p><a href="select.php">直さずにもどる</a></p>
</body>
</html>