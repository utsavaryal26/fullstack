-- Week 5: the accounts table. Run ONCE in phpMyAdmin (your database > SQL > Go).
-- password is VARCHAR(255) because password_hash() makes a long hash (60+ characters).
-- UNIQUE stops two accounts having the same username, even if the PHP check were skipped.
CREATE TABLE users (
  id       INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50)  NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);
