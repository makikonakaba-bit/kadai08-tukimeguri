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

function page_bottom() {
?>
</body>
</html>
<?php
}