-- Showcase: other developers' games with their own page on mms-gaming.com
-- (the Showcase Game Page marketing service). The list is /Showcase/ and each
-- game's page is /Showcase/<slug>/ (Showcase/<slug>/index.php + press-kit.php).
-- A game shows from live_from (US Central time) while published = 1.
-- Safe to run more than once.
CREATE TABLE IF NOT EXISTS showcase_games (
  id int NOT NULL AUTO_INCREMENT PRIMARY KEY,
  slug varchar(50) NOT NULL,
  title varchar(100) NOT NULL,
  developer varchar(100) NOT NULL,
  developer_url varchar(255) NOT NULL DEFAULT '',
  tagline varchar(255) NOT NULL DEFAULT '',
  thumbnail varchar(255) NOT NULL DEFAULT '',
  genre varchar(100) NOT NULL DEFAULT '',
  platforms varchar(255) NOT NULL DEFAULT '',
  order_ref char(11) DEFAULT NULL,
  live_from date DEFAULT NULL,
  published tinyint NOT NULL DEFAULT 1,
  sort_order int NOT NULL DEFAULT 100,
  created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY slug (slug),
  KEY order_ref (order_ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
