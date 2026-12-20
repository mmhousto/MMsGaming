-- Developer portal (dev.mms-gaming.com): developer accounts with email
-- confirmation and two-factor sign-in, and service orders paid through PayPal.
-- Safe to run more than once.
CREATE TABLE IF NOT EXISTS dev_accounts (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  email varchar(255) NOT NULL,
  name varchar(100) NOT NULL,
  studio varchar(100) NOT NULL DEFAULT '',
  password_hash varchar(255) NOT NULL,
  email_verified_at datetime DEFAULT NULL,
  session_version int NOT NULL DEFAULT 0,
  totp_secret varchar(255) DEFAULT NULL,
  totp_enabled tinyint NOT NULL DEFAULT 0,
  totp_last_step bigint NOT NULL DEFAULT 0,
  email_2fa tinyint NOT NULL DEFAULT 0,
  email_code_hash char(64) DEFAULT NULL,
  email_code_expires datetime DEFAULT NULL,
  last_login_at datetime DEFAULT NULL,
  created_at datetime NOT NULL,
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dev_tokens (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  account_id int NOT NULL,
  purpose varchar(10) NOT NULL,
  email varchar(255) NOT NULL,
  selector char(16) NOT NULL,
  token_hash char(64) NOT NULL,
  expires_at datetime NOT NULL,
  UNIQUE KEY selector (selector),
  KEY account_id (account_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dev_recovery_codes (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  account_id int NOT NULL,
  code_hash char(64) NOT NULL,
  used_at datetime DEFAULT NULL,
  KEY account_id (account_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dev_orders (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  ref char(11) NOT NULL,
  account_id int NOT NULL,
  service varchar(30) NOT NULL,
  amount decimal(10,2) DEFAULT NULL,
  status varchar(20) NOT NULL,
  game_title varchar(120) NOT NULL,
  game_url varchar(500) NOT NULL DEFAULT '',
  press_kit_url varchar(500) NOT NULL DEFAULT '',
  press_kit_file varchar(64) DEFAULT NULL,
  press_kit_name varchar(150) NOT NULL DEFAULT '',
  press_kit_token char(40) DEFAULT NULL,
  trailer_urls text NOT NULL,
  go_live_date date DEFAULT NULL,
  go_live_end date DEFAULT NULL,
  details text NOT NULL,
  txn_id varchar(64) DEFAULT NULL,
  paid_amount decimal(10,2) DEFAULT NULL,
  payer_email varchar(255) NOT NULL DEFAULT '',
  paid_at datetime DEFAULT NULL,
  created_at datetime NOT NULL,
  updated_at datetime NOT NULL,
  UNIQUE KEY ref (ref),
  UNIQUE KEY txn_id (txn_id),
  UNIQUE KEY press_kit_token (press_kit_token),
  KEY account_id (account_id),
  KEY status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS dev_order_events (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  order_id int NOT NULL,
  status varchar(20) NOT NULL,
  note text NOT NULL,
  created_at datetime NOT NULL,
  KEY order_id (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
