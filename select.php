<?php
// 部品3：残した夢を読み返す画面
require_once 'functions.php';
$user_id = require_login();

// ① DB につなぐ
$pdo = db_conn();

// ② 夢を、新しい日付から順にたのむ（同じ日なら、あとに書いたものが先）
$stmt = $pdo->prepare(
  "SELECT d.*, GROUP_CONCAT(f.name ORDER BY f.id SEPARATOR '、') AS feelings  -- いくつかある気持ちを1つにまとめる
   FROM dreams d
   LEFT JOIN dream_feelings df ON df.dream_id = d.id
   LEFT JOIN feelings f ON f.id = df.feeling_id
   WHERE d.user_id = :user_id
   GROUP BY d.id
   ORDER BY d.dream_date DESC, d.id DESC"
);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();

// ③ 全部の行を、配列で受け取る
$dreams = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ja">
<head><meta charset="UTF-8"><title>夢を読み返す</title></head>
<body>
  <h1>夢を読み返す</h1>
  <p><a href="index.php">夢を書く</a></p>
  <p><a href="logout.php">ログアウト</a></p>

  <?php if ($dreams === []): ?>
    <p>まだ夢がありません。</p>
  <?php endif; ?>

  <!-- ④ 夢の数だけ、同じ形をくり返す -->
  <?php foreach ($dreams as $dream): ?>
    <article>
      <h2><?= h(date('Y年n月j日', strtotime($dream['dream_date']))) ?></h2>
      <p><?= nl2br(h($dream['body'])) ?></p>
            <p>気持ち：<?= h($dream['feelings'] ?? 'なし') ?></p>
            <p><a href="detail.php?id=<?= h($dream['id']) ?>">直す</a></p>
          <form method="POST" action="delete.php" onsubmit="return confirm('この夢を消しますか？')">
        　  <input type="hidden" name="id" value="<?= h($dream['id']) ?>">　
            <button type="submit">消す</button>
      　　</form>
    </article>
  <?php endforeach; ?>
</body>
</html>
