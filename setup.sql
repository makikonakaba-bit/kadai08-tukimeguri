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
  name VARCHAR(20) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4;

INSERT INTO renshu_feelings (name) VALUES
  ('うれしい'), ('ほっとする'), ('なつかしい'), ('ふしぎ'), ('わくわく'), ('さみしい'),
  ('かなしい'), ('不安'), ('こわい'), ('怒り'), ('焦り'), ('恥ずかしい');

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
  name VARCHAR(20) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4;

INSERT INTO renshu_needs (name) VALUES
  ('安心'), ('つながり'), ('愛情'), ('信頼'), ('わかってもらうこと'), ('自由'),
  ('休むこと'), ('遊び'), ('成長'), ('表現すること'), ('役に立つこと'), ('自分らしさ');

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