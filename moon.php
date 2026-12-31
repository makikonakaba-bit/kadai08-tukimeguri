<?php
// 月の計算と、月の絵（DB とは関係のない道具）
const DAY = 86400;
const MONTH_DAYS = 29.530588;      // 新月から次の新月までの、平均の日数

// k 番目の新月の時刻（秒）。k = 334 が 2027年1月8日の新月。天文の近似式で、誤差は数分
function new_moon($k) {
  $t = $k / 1236.85;
  $s = fn($deg) => sin(deg2rad($deg));
  $e = 1 - 0.002516 * $t;
  $m = 2.5534 + 29.1053567 * $k;
  $n = 201.5643 + 385.81693528 * $k + 0.0107582 * $t * $t;
  $f = 160.7108 + 390.67050284 * $k - 0.0016118 * $t * $t;
  $jd = 2451550.09766 + 29.530588861 * $k + 0.00015437 * $t * $t
    - 0.4072 * $s($n) + 0.17241 * $e * $s($m) + 0.01608 * $s(2 * $n) + 0.01039 * $s(2 * $f)
    + 0.00739 * $e * $s($n - $m) - 0.00514 * $e * $s($n + $m) + 0.00208 * $e * $e * $s(2 * $m)
    - 0.00111 * $s($n - 2 * $f) - 0.00057 * $s($n + 2 * $f);
  return ($jd - 2440587.5) * DAY - 70;
}

// その巡りが始まる日（1 が第1巡り）
function cycle_start($cycle) {
  return date('Y-m-d', (int)new_moon(334 + $cycle - 1));
}

// その日が、第何巡りか
function cycle_of($date) {
  $c = (int)floor((strtotime($date) - strtotime('2027-01-08')) / DAY / MONTH_DAYS) + 2;
  while (cycle_start($c) > $date) $c--;
  return $c;
}

function cycle_name($cycle) {
  if ($cycle === 0) return '練習の巡り';
  return $cycle < 0 ? 'それ以前' : '第' . $cycle . '巡り';
}

// 巡りの何日目か
function cycle_day($date) {
  return (int)round((strtotime($date) - strtotime(cycle_start(cycle_of($date)))) / DAY) + 1;
}

// 月の満ちぐあい（0 が新月、0.5 が満月）
function moon_phase($time) {
  $k = (int)floor(($time - new_moon(334)) / DAY / MONTH_DAYS) + 335;
  while (new_moon($k) > $time) $k--;
  return ($time - new_moon($k)) / (new_moon($k + 1) - new_moon($k));
}

// 月の光の強さ（新月 0 〜 満月 1）。空と海の明るさを決めるのに使う
//   まず光って見える面の割合を出し、0.7乗して、細い月でも少し光が届くようにする
function moon_glow($phase) {
  return round(((1 - cos(2 * M_PI * $phase)) / 2) ** 0.7, 3);
}

function moon_name($phase) {
  $names = ['新月のころ', '満ちていく三日月', '上弦のころ', '満ちていく月', '満月のころ', '欠けていく月', '下弦のころ', '明け方の細い月'];
  return $names[(int)round($phase * 8) % 8];
}

// 月の絵（SVG）。$id は、同じ画面にいくつも出すときに、名前が重ならないようにするため
function moon_svg($phase, $id, $class) {
  $right = $phase < 0.5;                              // 満ちるときは右、欠けるときは左が光る
  $w = 100 * cos(2 * M_PI * $phase);
  $a = number_format(abs($w), 2, '.', '');
  $x = $right ? 140 : -140;
  $cx = $right ? 34 : -34;
  $sweep = $right === ($w > 0) ? 0 : 1;
  $blur = number_format(min(7, 0.6 + (100 - abs($w)) / 5), 1, '.', '');
  return <<<SVG
<svg class="$class" viewBox="-100 -100 200 200" aria-hidden="true"><defs>
<radialGradient id="g$id" gradientUnits="userSpaceOnUse" cx="$cx" cy="-26" r="138"><stop offset="0" stop-color="#fffdf7"/><stop offset=".45" stop-color="#fbf0df"/><stop offset=".78" stop-color="#e6d0bd"/><stop offset="1" stop-color="#b79b97"/></radialGradient>
<clipPath id="c$id"><circle r="100"/></clipPath>
<filter id="b$id" filterUnits="userSpaceOnUse" x="-170" y="-170" width="340" height="340"><feGaussianBlur stdDeviation="$blur"/></filter></defs>
<circle r="100"/><g clip-path="url(#c$id)"><path filter="url(#b$id)" fill="url(#g$id)" d="M0 150V100A$a 100 0 0 $sweep 0 -100V-150H{$x}V150Z"/></g></svg>
SVG;
}

// 「2026年12月28日（月）」の形にする
function date_ja($date) {
  return date('Y年n月j日', strtotime($date)) . '（' . mb_substr('日月火水木金土', (int)date('w', strtotime($date)), 1) . '）';
}
