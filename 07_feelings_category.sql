-- 気持ちに、分類と並び順を足す（setup.sql を前に実行した人だけ、1回実行する）
ALTER TABLE renshu_feelings
  ADD category VARCHAR(20) NULL,   -- 分類の名前（空なら、えらぶ画面に出さない）
  ADD sort     INT         NULL;   -- 並び順
