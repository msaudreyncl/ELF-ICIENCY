-- ELF-iciency Test clean installation schema
-- MySQL / MariaDB compatible. Drop the old database before importing.
CREATE DATABASE IF NOT EXISTS elficiency_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elficiency_db;

CREATE TABLE players (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  player_number VARCHAR(16) NOT NULL UNIQUE,
  display_name VARCHAR(80) NOT NULL,
  full_name VARCHAR(150) NULL,
  program VARCHAR(150) NULL,
  year_section VARCHAR(80) NULL,
  gcash_number VARCHAR(40) NULL,
  gcash_account_name VARCHAR(150) NULL,
  consent_at DATETIME NULL,
  status ENUM('IN_PROGRESS','PENDING_INFORMATION','FINALIZED') NOT NULL DEFAULT 'IN_PROGRESS',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE prize_categories (
  code VARCHAR(32) PRIMARY KEY,
  name VARCHAR(80) NOT NULL,
  description VARCHAR(255) NULL,
  threshold_ms INT UNSIGNED NULL,
  is_qualification TINYINT(1) NOT NULL DEFAULT 1,
  is_claimable TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO prize_categories (code,name,description,threshold_ms,is_qualification,is_claimable) VALUES
  ('NONE','No Prize','Timed-out or aborted attempt',NULL,0,0),
  ('MAJOR','Major Prize','Completed adjusted time up to 60 seconds',60000,1,0),
  ('MINOR','Minor Prize','Completed adjusted time up to 120 seconds',120000,1,0),
  ('CONSOLATION','Consolation Prize','Completed after the minor threshold',NULL,1,0),
  ('PARTICIPATION','Participation Prize','One prize for every registered participant',NULL,0,1),
  ('GRAND_CHAMPION','Grand Champion','Overall Rank 1 prize',NULL,0,1);

CREATE TABLE prize_inventory (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  prize_code VARCHAR(32) NOT NULL,
  quantity_total INT UNSIGNED NOT NULL DEFAULT 0,
  quantity_distributed INT UNSIGNED NOT NULL DEFAULT 0,
  notes VARCHAR(255) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_inventory_category FOREIGN KEY (prize_code) REFERENCES prize_categories(code)
) ENGINE=InnoDB;

CREATE TABLE game_sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  player_id INT UNSIGNED NOT NULL,
  attempt_number TINYINT UNSIGNED NOT NULL,
  outcome ENUM('COMPLETED','TIMED_OUT','ABORTED') NOT NULL,
  actual_ms INT UNSIGNED NOT NULL,
  contact_count INT UNSIGNED NOT NULL DEFAULT 0,
  penalty_ms INT UNSIGNED NOT NULL DEFAULT 0,
  adjusted_ms INT UNSIGNED NOT NULL,
  qualification_code VARCHAR(32) NOT NULL DEFAULT 'NONE',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_attempt_number (player_id,attempt_number),
  KEY idx_sessions_leaderboard (outcome,adjusted_ms),
  KEY idx_sessions_player (player_id),
  CONSTRAINT fk_sessions_player FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
  CONSTRAINT fk_sessions_qualification FOREIGN KEY (qualification_code) REFERENCES prize_categories(code)
) ENGINE=InnoDB;

CREATE TABLE prize_claims (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  player_id INT UNSIGNED NOT NULL,
  prize_type VARCHAR(32) NOT NULL,
  actual_prize VARCHAR(120) NULL,
  claimed TINYINT(1) NOT NULL DEFAULT 0,
  claimed_at DATETIME NULL,
  recorded_by VARCHAR(100) NULL,
  notes VARCHAR(255) NULL,
  UNIQUE KEY one_prize_type (player_id,prize_type),
  KEY idx_claim_status (claimed,claimed_at),
  CONSTRAINT fk_claim_player FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE,
  CONSTRAINT fk_claim_category FOREIGN KEY (prize_type) REFERENCES prize_categories(code)
) ENGINE=InnoDB;

CREATE TABLE competition_records (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  competition_name VARCHAR(150) NOT NULL DEFAULT 'DSP Fair',
  status ENUM('OPEN','CLOSED') NOT NULL DEFAULT 'OPEN',
  grand_champion_player_id INT UNSIGNED NULL,
  grand_champion_claim_id BIGINT UNSIGNED NULL,
  opened_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  closed_at DATETIME NULL,
  CONSTRAINT fk_competition_winner FOREIGN KEY (grand_champion_player_id) REFERENCES players(id) ON DELETE SET NULL,
  CONSTRAINT fk_competition_claim FOREIGN KEY (grand_champion_claim_id) REFERENCES prize_claims(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE game_settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value VARCHAR(255) NOT NULL,
  value_type ENUM('INTEGER','BOOLEAN','TEXT') NOT NULL DEFAULT 'TEXT',
  description VARCHAR(255) NULL,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO game_settings (setting_key,setting_value,value_type,description) VALUES
 ('attempts_per_player','2','INTEGER','Maximum attempts per participant'),
 ('time_limit_ms','90000','INTEGER','Actual gameplay limit; 90 seconds'),
 ('contact_penalty_ms','5000','INTEGER','Penalty per validated wire contact'),
 ('countdown_seconds','3','INTEGER','Pre-game countdown duration'),
 ('simulation_mode','1','BOOLEAN','Allow facilitator simulation controls');

INSERT INTO prize_inventory (prize_code,quantity_total,quantity_distributed,notes) VALUES
 ('PARTICIPATION',0,0,'Set quantity when physical prizes are received'),
 ('GRAND_CHAMPION',1,0,'Separate prize for overall Rank 1');
