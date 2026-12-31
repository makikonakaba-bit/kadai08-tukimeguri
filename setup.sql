-- 月めぐり夢日記（練習版）：表を全部まとめて作る設計図
-- 新しい場所で動かすとき、phpMyAdmin で DB を選んでから、1回だけ実行する

-- ① 会員の名簿
CREATE TABLE renshu_users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,          -- 読めない形に変えたもの
  created_at DATETIME     NOT NULL
) DEFAULT CHARSET=utf8mb4;

-- ② 夢
CREATE TABLE renshu_dreams (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  user_id    INT      NOT NULL,              -- だれの夢か
  dream_date DATE     NOT NULL,              -- 目が覚めた日
  body       TEXT     NOT NULL,              -- 夢の文章
  created_at DATETIME NOT NULL,              -- 書いた日時
  own        TEXT     NULL,                  -- 読んで感じた、自分のことば
  asks       TEXT     NULL,                  -- AIの問いと、自分の連想
  reading    TEXT     NULL                   -- AIのふりかえり
) DEFAULT CHARSET=utf8mb4;

-- ③ 気持ちの一覧と、夢につなぐ表
CREATE TABLE renshu_feelings (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL UNIQUE,
  category VARCHAR(20) NULL,                 -- 分類の名前
  sort     INT         NULL                  -- 並び順
) DEFAULT CHARSET=utf8mb4;

INSERT INTO renshu_feelings (name, category, sort) VALUES
  ('うれしい', '気持ち', 1),
  ('ほっとする', '気持ち', 2),
  ('なつかしい', '気持ち', 3),
  ('ふしぎ', '気持ち', 4),
  ('わくわく', '気持ち', 5),
  ('さみしい', '気持ち', 6),
  ('かなしい', '気持ち', 7),
  ('不安', '気持ち', 8),
  ('こわい', '気持ち', 9),
  ('怒り', '気持ち', 10),
  ('焦り', '気持ち', 11),
  ('恥ずかしい', '気持ち', 12);

CREATE TABLE renshu_dream_feelings (
  dream_id   INT NOT NULL,
  feeling_id INT NOT NULL,
  PRIMARY KEY (dream_id, feeling_id),
  FOREIGN KEY (dream_id)   REFERENCES renshu_dreams(id) ON DELETE CASCADE,
  FOREIGN KEY (feeling_id) REFERENCES renshu_feelings(id)
) DEFAULT CHARSET=utf8mb4;

-- ④ 大切にしたかったこと（ニーズ）の一覧と、夢につなぐ表
CREATE TABLE renshu_needs (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL UNIQUE,
  category VARCHAR(20) NULL,                 -- 分類の名前
  sort     INT         NULL                  -- 並び順
) DEFAULT CHARSET=utf8mb4;

INSERT INTO renshu_needs (name, category, sort) VALUES
  ('安心', 'ニーズ', 1),
  ('つながり', 'ニーズ', 2),
  ('愛情', 'ニーズ', 3),
  ('信頼', 'ニーズ', 4),
  ('わかってもらうこと', 'ニーズ', 5),
  ('自由', 'ニーズ', 6),
  ('休むこと', 'ニーズ', 7),
  ('遊び', 'ニーズ', 8),
  ('成長', 'ニーズ', 9),
  ('表現すること', 'ニーズ', 10),
  ('役に立つこと', 'ニーズ', 11),
  ('自分らしさ', 'ニーズ', 12);

CREATE TABLE renshu_dream_needs (
  dream_id INT NOT NULL,
  need_id  INT NOT NULL,
  PRIMARY KEY (dream_id, need_id),
  FOREIGN KEY (dream_id) REFERENCES renshu_dreams(id) ON DELETE CASCADE,
  FOREIGN KEY (need_id)  REFERENCES renshu_needs(id)
) DEFAULT CHARSET=utf8mb4;

-- ⑤ 巡りや1年のパターン
CREATE TABLE renshu_patterns (
  user_id    INT         NOT NULL,
  period     VARCHAR(20) NOT NULL,           -- 「cycle0」や「year2026」
  reading    TEXT        NOT NULL,           -- AIが読んだパターン
  created_at DATETIME    NOT NULL,
  PRIMARY KEY (user_id, period)
) DEFAULT CHARSET=utf8mb4;