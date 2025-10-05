-- ==============================================
-- PSXGems Gambling Website - Database Schema
-- ==============================================
-- Bu dosyayı veritabanınıza import edin
-- ==============================================

-- Veritabanı oluştur (eğer yoksa)
CREATE DATABASE IF NOT EXISTS psxgems_gambling CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE psxgems_gambling;

-- ==============================================
-- TABLOLAR
-- ==============================================

-- 1. USER TABLOSU - Kullanıcı bilgileri
CREATE TABLE IF NOT EXISTS `user` (
    `user_id` INT PRIMARY KEY,
    `username` VARCHAR(255) NOT NULL,
    `rank` INT DEFAULT 0,
    `banned` TINYINT(1) DEFAULT 0,
    `ban_reason` TEXT,
    `description` TEXT,
    `thumbnail` VARCHAR(500),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_username` (`username`),
    INDEX `idx_rank` (`rank`),
    INDEX `idx_banned` (`banned`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. SESSION TABLOSU - Oturum yönetimi
CREATE TABLE IF NOT EXISTS `session` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `session_id` VARCHAR(255) NOT NULL UNIQUE,
    `user_id` INT NOT NULL,
    `last_activity` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `user_agent` VARCHAR(255),
    `ip_address` VARCHAR(45),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_session_id` (`session_id`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_last_activity` (`last_activity`),
    FOREIGN KEY (`user_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. GAME TABLOSU - Oyun kayıtları
CREATE TABLE IF NOT EXISTS `game` (
    `game_id` INT AUTO_INCREMENT PRIMARY KEY,
    `starter_id` INT NOT NULL,
    `player_id` INT,
    `starter_side` TINYINT(1) NOT NULL, -- 0=red, 1=blue
    `winner_side` TINYINT(1),
    `starter_value` DECIMAL(15,2) NOT NULL,
    `player_value` DECIMAL(15,2),
    `starter_items` JSON,
    `player_items` JSON,
    `server_seed` VARCHAR(255),
    `client_seed` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `end_date` TIMESTAMP NULL,
    `status` ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    INDEX `idx_starter_id` (`starter_id`),
    INDEX `idx_player_id` (`player_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`),
    FOREIGN KEY (`starter_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`player_id`) REFERENCES `user`(`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. INVENTORY TABLOSU - Kullanıcı envanteri
CREATE TABLE IF NOT EXISTS `inventory` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `item_id` VARCHAR(255) NOT NULL,
    `item_name` VARCHAR(255) NOT NULL,
    `item_value` DECIMAL(15,2) NOT NULL,
    `item_image` VARCHAR(500),
    `display_name` VARCHAR(255),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_item_id` (`item_id`),
    INDEX `idx_item_value` (`item_value`),
    FOREIGN KEY (`user_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. GIVEAWAY TABLOSU - Çekiliş kayıtları
CREATE TABLE IF NOT EXISTS `giveaway` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `starter_id` INT NOT NULL,
    `item_ids` JSON NOT NULL,
    `duration` INT NOT NULL, -- saniye cinsinden
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `end_time` TIMESTAMP NOT NULL,
    `winner_id` INT,
    `status` ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    `participants` JSON,
    INDEX `idx_starter_id` (`starter_id`),
    INDEX `idx_winner_id` (`winner_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_end_time` (`end_time`),
    FOREIGN KEY (`starter_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`winner_id`) REFERENCES `user`(`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. ITEM_DICTIONARY TABLOSU - Eşya sözlüğü
CREATE TABLE IF NOT EXISTS `item_dictionary` (
    `item_id` VARCHAR(255) PRIMARY KEY,
    `item_name` VARCHAR(255) NOT NULL,
    `item_value` DECIMAL(15,2) NOT NULL,
    `item_image` VARCHAR(500),
    `item_type` VARCHAR(100),
    `rarity` VARCHAR(50),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_item_name` (`item_name`),
    INDEX `idx_item_value` (`item_value`),
    INDEX `idx_item_type` (`item_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. SETTINGS TABLOSU - Site ayarları
CREATE TABLE IF NOT EXISTS `settings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `setting` VARCHAR(255) NOT NULL UNIQUE,
    `value` VARCHAR(255) NOT NULL,
    `enabled` TINYINT(1) DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_setting` (`setting`),
    INDEX `idx_enabled` (`enabled`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. HISTORY TABLOSU - İşlem geçmişi
CREATE TABLE IF NOT EXISTS `history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `action` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `amount` DECIMAL(15,2),
    `game_id` INT,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_action` (`action`),
    INDEX `idx_created_at` (`created_at`),
    FOREIGN KEY (`user_id`) REFERENCES `user`(`user_id`) ON DELETE CASCADE,
    FOREIGN KEY (`game_id`) REFERENCES `game`(`game_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==============================================
-- BAŞLANGIÇ VERİLERİ
-- ==============================================

-- Site ayarları
INSERT INTO `settings` (`setting`, `value`, `enabled`) VALUES
('maintenance', '0', 0),
('max_game_items', '30', 1),
('min_game_value', '10', 1),
('tax_rate', '0.05', 1),
('site_name', 'PSXGems', 1),
('site_description', 'The best PS99 coinflipping site', 1);

-- Örnek admin kullanıcı (ID: 1)
INSERT INTO `user` (`user_id`, `username`, `rank`, `banned`, `description`, `thumbnail`) VALUES
(1, 'Admin', 1, 0, 'Site Administrator', 'https://tr.rbxcdn.com/30DAY-AvatarHeadshot-246700B3753E738491C78158306228CC-Png/150/150/AvatarHeadshot/Png/noFilter');

-- ==============================================
-- İNDEXLER VE OPTİMİZASYONLAR
-- ==============================================

-- Performans için ek indexler
CREATE INDEX `idx_game_starter_side` ON `game`(`starter_side`);
CREATE INDEX `idx_game_winner_side` ON `game`(`winner_side`);
CREATE INDEX `idx_inventory_user_item` ON `inventory`(`user_id`, `item_id`);
CREATE INDEX `idx_giveaway_end_status` ON `giveaway`(`end_time`, `status`);

-- ==============================================
-- TRIGGER'LAR (Otomatik güncellemeler)
-- ==============================================

-- Oyun tamamlandığında otomatik güncelleme
DELIMITER $$
CREATE TRIGGER `update_game_status` 
BEFORE UPDATE ON `game`
FOR EACH ROW
BEGIN
    IF NEW.end_date IS NOT NULL AND OLD.end_date IS NULL THEN
        SET NEW.status = 'completed';
    END IF;
END$$
DELIMITER ;

-- ==============================================
-- VIEW'LAR (Görünümler)
-- ==============================================

-- Aktif oyunlar görünümü
CREATE VIEW `active_games` AS
SELECT 
    g.*,
    u1.username as starter_name,
    u2.username as player_name,
    (g.starter_value + COALESCE(g.player_value, 0)) as total_value
FROM `game` g
LEFT JOIN `user` u1 ON g.starter_id = u1.user_id
LEFT JOIN `user` u2 ON g.player_id = u2.user_id
WHERE g.status = 'active';

-- Kullanıcı istatistikleri görünümü
CREATE VIEW `user_stats` AS
SELECT 
    u.user_id,
    u.username,
    u.rank,
    COUNT(DISTINCT g1.game_id) as games_started,
    COUNT(DISTINCT g2.game_id) as games_joined,
    COUNT(DISTINCT CASE WHEN g1.winner_side = g1.starter_side THEN g1.game_id END) as games_won,
    COALESCE(SUM(CASE WHEN g1.winner_side = g1.starter_side THEN g1.starter_value + g1.player_value ELSE 0 END), 0) as total_winnings
FROM `user` u
LEFT JOIN `game` g1 ON u.user_id = g1.starter_id AND g1.status = 'completed'
LEFT JOIN `game` g2 ON u.user_id = g2.player_id AND g2.status = 'completed'
GROUP BY u.user_id, u.username, u.rank;

-- ==============================================
-- STORED PROCEDURE'LAR
-- ==============================================

-- Kullanıcı envanterini getir
DELIMITER $$
CREATE PROCEDURE `GetUserInventory`(IN user_id_param INT)
BEGIN
    SELECT 
        i.*,
        id.item_name,
        id.item_image,
        id.item_type,
        id.rarity
    FROM `inventory` i
    LEFT JOIN `item_dictionary` id ON i.item_id = id.item_id
    WHERE i.user_id = user_id_param
    ORDER BY i.item_value DESC;
END$$
DELIMITER ;

-- Oyun oluştur
DELIMITER $$
CREATE PROCEDURE `CreateGame`(
    IN starter_id_param INT,
    IN starter_side_param TINYINT(1),
    IN starter_value_param DECIMAL(15,2),
    IN starter_items_param JSON
)
BEGIN
    INSERT INTO `game` (
        `starter_id`, 
        `starter_side`, 
        `starter_value`, 
        `starter_items`
    ) VALUES (
        starter_id_param, 
        starter_side_param, 
        starter_value_param, 
        starter_items_param
    );
    
    SELECT LAST_INSERT_ID() as game_id;
END$$
DELIMITER ;

-- ==============================================
-- TAMAMLANDI!
-- ==============================================

-- Veritabanı şeması hazır!
-- Bu dosyayı MySQL/PostgreSQL'e import edin
-- 
-- MySQL için:
-- mysql -u username -p database_name < database_schema.sql
--
-- phpMyAdmin için:
-- 1. phpMyAdmin'e giriş yap
-- 2. Import sekmesi
-- 3. Bu dosyayı seç
-- 4. Go butonuna bas
