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
    <button type="submit">直した内容で残す</button>
  </form>
  <p><a href="select.php">直さずにもどる</a></p>
</body>
</html>