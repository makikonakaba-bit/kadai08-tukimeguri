-- 部品7：大切にしたかったこと（ニーズ）と、夢につなぐ表（03 のあとに1回だけ実行）
CREATE TABLE yume_renshu.needs (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4;

INSERT INTO yume_renshu.needs (name) VALUES
  ('安心'), ('つながり'), ('愛情'), ('信頼'), ('わかってもらうこと'), ('自由'),
  ('休むこと'), ('遊び'), ('成長'), ('表現すること'), ('役に立つこと'), ('自分らしさ');

CREATE TABLE yume_renshu.dream_needs (
  dream_id INT NOT NULL,
  need_id  INT NOT NULL,
  PRIMARY KEY (dream_id, need_id),
  FOREIGN KEY (dream_id) REFERENCES yume_renshu.dreams(id) ON DELETE CASCADE,
  FOREIGN KEY (need_id)  REFERENCES yume_renshu.needs(id)
) DEFAULT CHARSET=utf8mb4;