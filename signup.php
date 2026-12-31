<?php
// 会員になる画面
require_once 'functions.php';
require_once 'parts.php';
page_top('会員になる');
?>
  <form method="POST" action="signup_act.php">
    <p>名前 <input type="text" name="name" required></p>
    <p>パスワード（8文字以上） <input type="password" name="password" minlength="8" required></p>
    <p>合言葉 <input type="password" name="aikotoba" autocomplete="off" required></p>
    <button type="submit">登録する</button>
  </form>
  <p>もう会員の方は、<a href="login.php">ログイン</a></p>
<?php page_bottom(); ?>