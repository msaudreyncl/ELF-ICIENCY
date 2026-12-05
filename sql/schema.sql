CREATE DATABASE IF NOT EXISTS elficiency_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elficiency_db;

CREATE TABLE IF NOT EXISTS players (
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
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS game_sessions (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  player_id INT UNSIGNED NOT NULL,
  attempt_number TINYINT UNSIGNED NOT NULL,
  outcome ENUM('COMPLETED','TIMED_OUT','ABORTED') NOT NULL,
  actual_ms INT UNSIGNED NOT NULL,
  contact_count INT UNSIGNED NOT NULL DEFAULT 0,
  penalty_ms INT UNSIGNED NOT NULL DEFAULT 0,
  adjusted_ms INT UNSIGNED NOT NULL,
  prize_tier ENUM('MAJOR','MINOR','NONE') NOT NULL DEFAULT 'NONE',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY one_attempt_number (player_id, attempt_number),
  KEY best_time (adjusted_ms),
  CONSTRAINT fk_sessions_player FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS prize_claims (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  player_id INT UNSIGNED NOT NULL UNIQUE,
  tier ENUM('MAJOR','MINOR','NONE') NOT NULL,
  claimed_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_claim_player FOREIGN KEY (player_id) REFERENCES players(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS game_settings (
  setting_key VARCHAR(80) PRIMARY KEY,
  setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin_users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(80) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT IGNORE INTO game_settings (setting_key,setting_value) VALUES ('attempts_per_player','2'),('time_limit_ms','180000'),('contact_penalty_ms','5000'),('major_threshold_ms','60000'),('minor_threshold_ms','120000');
