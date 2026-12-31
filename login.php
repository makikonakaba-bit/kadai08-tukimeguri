<?php
// ログインの画面
require_once 'functions.php';
require_once 'parts.php';
page_top('ログイン');
?>
  <form method="POST" action="login_act.php">
    <p>名前 <input type="text" name="name" required></p>
    <p>パスワード <input type="password" name="password" required></p>
    <button type="submit">ログイン</button>
  </form>
  <p>はじめての方は、<a href="signup.php">会員になる</a></p>
<?php page_bottom(); ?>