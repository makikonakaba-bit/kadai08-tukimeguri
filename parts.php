<?php
// どの画面にも出る部分（画面のはじまりと、おわり）

    require_once 'moon.php';

function page_top($title) {
  $phase = moon_phase(time());
?>

<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title><?= h($title) ?></title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Klee+One:wght@400;600&display=swap">
  <link rel="stylesheet" href="style.css?v=<?= filemtime(__DIR__ . '/style.css') ?>">
</head>
<body>
  <header class="sky">
    <p class="brand">月めぐり<br>夢日記</p>
    <p><?= h(moon_name($phase)) ?></p>
    <?= moon_svg($phase, 'top', 'moon') ?>
  </header>
  <h1><?= h($title) ?></h1>
<?php
}

// 気持ちやニーズを、分類ごとに開いてえらぶ欄（$field は送るときの名前、$checked は、もう付いている言葉の番号）
function words_picker($words, $field, $checked = []) {
  $groups = [];
  foreach ($words as $n) {
    $on = in_array($n['id'], $checked);
    if ($n['category'] === null && !$on) continue;      // 前の言葉は、付いている夢でだけ出す
    $groups[$n['category'] ?? '前にえらんだ言葉'][] = $n + ['on' => $on];
  }
  echo '<div class="words">';
  foreach ($groups as $category => $list):
?>
    <details<?= in_array(true, array_column($list, 'on')) ? ' open' : '' ?>>
      <summary><?= h($category) ?></summary>
      <?php foreach ($list as $n): ?>
        <label><input type="checkbox" name="<?= h($field) ?>[]" value="<?= h($n['id']) ?>"<?= $n['on'] ? ' checked' : '' ?>><?= h($n['name']) ?></label>
      <?php endforeach; ?>
    </details>
<?php
  endforeach;
  echo '</div>';
}

function page_bottom() {
?>
</body>
</html>
<?php
}