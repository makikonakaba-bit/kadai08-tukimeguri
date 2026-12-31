<?php
// 部品10：夢を1つ、AIと一緒にふりかえる画面
require_once 'functions.php';
require_once 'parts.php';
require_once 'ai.php';
$user_id = require_login();
session_write_close();          // AIを待つあいだ、ほかの画面を止めない

// ① 自分の夢を1つ取り出す
$stmt = db_conn()->prepare('SELECT * FROM dreams WHERE id = :id AND user_id = :user_id');
$stmt->bindValue(':id', (int)($_POST['id'] ?? 0), PDO::PARAM_INT);
$stmt->bindValue(':user_id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$dream = $stmt->fetch(PDO::FETCH_ASSOC);
if ($dream === false) {
  header('Location: select.php');
  exit();
}

// ② 夢と、書いてもらった連想をAIに渡して、返事をもらう
$text = '夢：' . $dream['body'];
$answers = (array)($_POST['answer'] ?? []);
foreach ((array)($_POST['question'] ?? []) as $i => $question) {
  $answer = trim((string)($answers[$i] ?? ''));
  $text .= "\n\n問い：" . $question . "\n本人の連想：" . ($answer === '' ? '（書かれていない）' : $answer);
}
$reply = ask_claude($text);

page_top('夢をふりかえる');
?>
  <article><p><?= nl2br(h($dream['body'])) ?></p></article>
  <p><?= nl2br(h($reply ?? 'うまくつながりませんでした。少し待って、もう一度ためしてください。')) ?></p>

  <!-- ③ 読んで感じたことを、自分のことばで残す -->
  <form method="POST" action="own.php">
    <input type="hidden" name="id" value="<?= h($dream['id']) ?>">
    <p><label for="own">しっくりきたこと、違うと感じたこと</label></p>
    <textarea id="own" name="own" rows="4" placeholder="ご自分のことばで"><?= h($dream['own'] ?? '') ?></textarea>
    <p><button type="submit">ことばを残す</button></p>
  </form>

  <p><a href="select.php">一覧にもどる</a></p>
<?php page_bottom(); ?>