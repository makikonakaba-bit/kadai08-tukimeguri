-- 部品6：会員の名簿と、夢の持ち主（01 のあとに1回だけ実行）
CREATE TABLE yume_renshu.users (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(50)  NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,
  created_at DATETIME     NOT NULL
) DEFAULT CHARSET=utf8mb4;

ALTER TABLE yume_renshu.dreams ADD user_id INT NOT NULL AFTER id;
UPDATE yume_renshu.dreams SET user_id = 1;