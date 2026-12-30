-- 部品1：夢を入れる箱（表）を作る
-- phpMyAdmin の「SQL」タブに貼って、1回だけ実行します

CREATE DATABASE IF NOT EXISTS yume_renshu DEFAULT CHARACTER SET utf8mb4;

CREATE TABLE yume_renshu.dreams (
  id         INT AUTO_INCREMENT PRIMARY KEY,   -- 夢の番号（自動で増える）
  dream_date DATE NOT NULL,                    -- 目が覚めた日
  body       TEXT NOT NULL,                    -- 夢の文章
  created_at DATETIME NOT NULL                 -- 書いた日時
) DEFAULT CHARSET=utf8mb4;

-- ためしに1つ入れておく
INSERT INTO yume_renshu.dreams (dream_date, body, created_at)
VALUES (CURDATE(), '海の上を歩く夢を見た', now());
