-- ============================================================
-- CryptoVision Database Schema
-- ============================================================

CREATE DATABASE IF NOT EXISTS cryptovision CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE cryptovision;

-- ============================================================
-- Table: users
-- ============================================================
CREATE TABLE IF NOT EXISTS users (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    senha       VARCHAR(255) NOT NULL,
    idioma      VARCHAR(10)  NOT NULL DEFAULT 'pt',
    tema        ENUM('dark','light') NOT NULL DEFAULT 'dark',
    role        ENUM('user','admin') NOT NULL DEFAULT 'user',
    avatar      VARCHAR(255) DEFAULT NULL,
    reset_token VARCHAR(255) DEFAULT NULL,
    reset_expires DATETIME   DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email)
) ENGINE=InnoDB;

-- ============================================================
-- Table: cryptocurrencies (cache local)
-- ============================================================
CREATE TABLE IF NOT EXISTS cryptocurrencies (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    coin_id     VARCHAR(100) NOT NULL UNIQUE,
    nome        VARCHAR(100) NOT NULL,
    simbolo     VARCHAR(20)  NOT NULL,
    preco       DECIMAL(20,8) DEFAULT 0,
    market_cap  BIGINT UNSIGNED DEFAULT 0,
    volume      BIGINT UNSIGNED DEFAULT 0,
    variacao_24h DECIMAL(10,4) DEFAULT 0,
    image       VARCHAR(500)  DEFAULT NULL,
    rank        INT UNSIGNED  DEFAULT 0,
    cached_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_coin_id (coin_id),
    INDEX idx_rank   (rank)
) ENGINE=InnoDB;

-- ============================================================
-- Table: favorites
-- ============================================================
CREATE TABLE IF NOT EXISTS favorites (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    crypto_id   VARCHAR(100) NOT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_crypto (user_id, crypto_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;

-- ============================================================
-- Table: alerts
-- ============================================================
CREATE TABLE IF NOT EXISTS alerts (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT UNSIGNED NOT NULL,
    crypto_id   VARCHAR(100) NOT NULL,
    tipo_alerta ENUM('above','below') NOT NULL,
    valor_alvo  DECIMAL(20,8) NOT NULL,
    status      ENUM('active','triggered','cancelled') NOT NULL DEFAULT 'active',
    triggered_at DATETIME DEFAULT NULL,
    created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_alerts (user_id),
    INDEX idx_status      (status)
) ENGINE=InnoDB;

-- ============================================================
-- Table: history
-- ============================================================
CREATE TABLE IF NOT EXISTS history (
    id                INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id           INT UNSIGNED NOT NULL,
    crypto_id         VARCHAR(100) NOT NULL,
    acao              ENUM('view','search','favorite','alert') NOT NULL DEFAULT 'view',
    data_visualizacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_history (user_id),
    INDEX idx_data         (data_visualizacao)
) ENGINE=InnoDB;

-- ============================================================
-- Table: sessions (server-side session store optional)
-- ============================================================
CREATE TABLE IF NOT EXISTS sessions (
    id         VARCHAR(128) PRIMARY KEY,
    user_id    INT UNSIGNED NOT NULL,
    ip_address VARCHAR(45)  DEFAULT NULL,
    user_agent VARCHAR(255) DEFAULT NULL,
    payload    TEXT,
    expires_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================================
-- Seed: demo admin user  (password: Admin@1234)
-- ============================================================
INSERT IGNORE INTO users (nome, email, senha, role, tema) VALUES
('Admin CryptoVision', 'admin@cryptovision.com',
 '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'dark');