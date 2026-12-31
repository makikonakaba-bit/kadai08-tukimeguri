<?php
// 部品10：夢を1つ、AIと一緒にふりかえる画面（ふりかえりは残るので、あとから何度でも開ける）
require_once 'functions.php';
require_once 'parts.php';
require_once 'ai.php';
$user_id = require_login();
session_write_close();          // AIを待つあいだ、ほかの画面を止めない

// ① 自分の夢を1つ取り出す
$pdo = db_conn();
$stmt = $pdo->prepare('SELECT * FROM renshu_dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id', (int)($_POST['id'] ?? $_GET['id'] ?? 0), PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$dream = $stmt->fetch(PDO::FETCH_ASSOC);
if ($dream === false) {
  header('Location: select.php');
  exit();
}

// ② ボタンから来たときだけ、AIに頼む
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  // 問いと連想を組にする。届いていなければ、前に残した分を使う
  $asks = json_decode($dream['asks'] ?? '[]', true);
  if (isset($_POST['question'])) {
    $asks = [];
    foreach ((array)$_POST['question'] as $i => $question) {
      $asks[] = ['question' => (string)$question, 'answer' => trim((string)($_POST['answer'][$i] ?? ''))];
    }
    // AIに頼む前に残す。このあと失敗しても、書いたものは消えない
    $stmt = $pdo->prepare('UPDATE renshu_dreams SET asks = :asks WHERE id = :id');
    $stmt->bindValue(':asks', json_encode($asks, JSON_UNESCAPED_UNICODE), PDO::PARAM_STR);
    $stmt->bindValue(':id', $dream['id'], PDO::PARAM_INT);
    $stmt->execute();
  }

  $text = '夢：' . $dream['body'];
  foreach ($asks as $a) {
    $text .= "\n\n問い：" . $a['question'] . "\n本人の連想：" . ($a['answer'] === '' ? '（書かれていない）' : $a['answer']);
  }
  $reply = ask_claude($text);

  // 返事が来たら残す
  if ($reply !== null) {
    $stmt = $pdo->prepare('UPDATE renshu_dreams SET reading = :reading WHERE id = :id');
    $stmt->bindValue(':reading', $reply, PDO::PARAM_STR);
    $stmt->bindValue(':id', $dream['id'], PDO::PARAM_INT);
    $stmt->execute();
  }

  // 読む画面へ移る。こうすると、再読み込みしてもAIをもう一度呼ばない
  header('Location: reflect.php?id=' . $dream['id'] . ($reply === null ? '&ng=1' : ''));
  exit();
}

page_top('夢をふりかえる');
?>
  <article><p><?= nl2br(h($dream['body'])) ?></p></article>

  <?php if (isset($_GET['ng'])): ?>
    <p>うまくつながりませんでした。書いたことは残っています。</p>
    <form method="POST" action="reflect.php" onsubmit="const b = this.querySelector('button'); b.textContent = '読んでいます…'; b.disabled = true;">
      <input type="hidden" name="id" value="<?= h($dream['id']) ?>">
      <p><button type="submit">もう一度ためす</button></p>
    </form>
  <?php endif; ?>

  <?php if ($dream['reading'] !== null): ?>
    <p><?= nl2br(h($dream['reading'])) ?></p>

    <!-- ③ 読んで感じたことを、自分のことばで残す -->
    <form method="POST" action="own.php">
      <input type="hidden" name="id" value="<?= h($dream['id']) ?>">
      <p><label for="own">しっくりきたこと、違うと感じたこと</label></p>
      <textarea id="own" name="own" rows="4" placeholder="ご自分のことばで"><?= h($dream['own'] ?? '') ?></textarea>
      <p><button type="submit">ことばを残す</button></p>
    </form>
  <?php endif; ?>

  <p><a href="select.php">一覧にもどる</a></p>
<?php page_bottom(); ?>