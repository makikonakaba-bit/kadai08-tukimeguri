<?php
// 部品10：ふりかえる前に、連想をたずねる画面
require_once 'functions.php';
require_once 'parts.php';
require_once 'ai.php';
$user_id = require_login();
session_write_close();

// ① 自分の夢を1つ取り出す
$stmt = db_conn()->prepare('SELECT * FROM renshu_dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id', (int)($_POST['id'] ?? 0), PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$dream = $stmt->fetch(PDO::FETCH_ASSOC);
if ($dream === false) {
  header('Location: select.php');
  exit();
}

// ② AIに問いを作ってもらい、1行ずつに分ける
$reply = ask_claude('夢：' . $dream['body'], ASK_ROLE);
$questions = preg_split('/\R+/u', trim((string)$reply), -1, PREG_SPLIT_NO_EMPTY);

page_top('浮かんでくること');
?>
  <article><p><?= nl2br(h($dream['body'])) ?></p></article>

  <?php if ($questions === []): ?>
    <p>うまくつながりませんでした。少し待って、もう一度ためしてください。</p>
  <?php else: ?>
    <p>最初に浮かんだことを、一言でも。飛ばしても大丈夫です。</p>
    <form method="POST" action="reflect.php" onsubmit="const b = this.querySelector('button'); b.textContent = '読んでいます…'; b.disabled = true;">
      <input type="hidden" name="id" value="<?= h($dream['id']) ?>">
      <?php foreach ($questions as $i => $question): ?>
        <p><label for="a<?= $i ?>"><?= h($question) ?></label></p>
        <input type="hidden" name="question[]" value="<?= h($question) ?>">
        <textarea id="a<?= $i ?>" name="answer[]" rows="2"></textarea>
      <?php endforeach; ?>
      <p><button type="submit">ふりかえりを読む</button></p>
    </form>
  <?php endif; ?>

  <p><a href="select.php">一覧にもどる</a></p>
<?php page_bottom(); ?>
