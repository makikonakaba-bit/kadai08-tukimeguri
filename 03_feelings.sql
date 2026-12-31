-- 部品7：気持ちの一覧と、夢につなぐ表（02 のあとに1回だけ実行）
CREATE TABLE yume_renshu.feelings (
  id   INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(20) NOT NULL UNIQUE
) DEFAULT CHARSET=utf8mb4;

INSERT INTO yume_renshu.feelings (name) VALUES
  ('うれしい'), ('ほっとする'), ('なつかしい'), ('ふしぎ'), ('わくわく'), ('さみしい'),
  ('かなしい'), ('不安'), ('こわい'), ('怒り'), ('焦り'), ('恥ずかしい');

CREATE TABLE yume_renshu.dream_feelings (
  dream_id   INT NOT NULL,
  feeling_id INT NOT NULL,
  PRIMARY KEY (dream_id, feeling_id),
  FOREIGN KEY (dream_id)   REFERENCES yume_renshu.dreams(id) ON DELETE CASCADE,
  FOREIGN KEY (feeling_id) REFERENCES yume_renshu.feelings(id)
) DEFAULT CHARSET=utf8mb4;