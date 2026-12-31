<?php
// 何度も使う道具を、まとめておくファイル

// 「今日」を日本の時間で数える
date_default_timezone_set('Asia/Tokyo');

// ログインの番号札に、このアプリだけの名前を付ける
session_name('YUMERENSHU');

// ① 文字を安全に画面に出す
function h($string) {
  return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

// ② DB につなぐ
function db_conn() {
  require 'config.php';
  $db = 'mysql:dbname=' . $db_name . ';charset=utf8mb4;host=' . $db_host;
  return new PDO($db, $db_user, $db_pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
}

// ③ 番号札を確かめる（ない人は、ログインの画面へ）
function require_login() {
  session_start();
  if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
  }
  return $_SESSION['user_id'];
}