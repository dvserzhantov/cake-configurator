CREATE TABLE IF NOT EXISTS cake_orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    source ENUM('web','telegram') NOT NULL DEFAULT 'web',
    status VARCHAR(40) NOT NULL DEFAULT 'new',
    customer_name VARCHAR(160) NOT NULL,
    phone VARCHAR(80) NOT NULL,
    telegram_user_id BIGINT NULL,
    telegram_chat_id BIGINT NULL,
    delivery_date DATE NULL,
    delivery_time VARCHAR(40) NULL,
    weight_kg DECIMAL(4,1) NOT NULL DEFAULT 2.0,
    servings VARCHAR(80) NULL,
    filling VARCHAR(120) NOT NULL,
    theme VARCHAR(255) NULL,
    decor VARCHAR(120) NULL,
    inscription VARCHAR(255) NULL,
    delivery_type VARCHAR(80) NULL,
    delivery_address VARCHAR(255) NULL,
    comment TEXT NULL,
    uploaded_file_path VARCHAR(255) NULL,
    estimated_price INT UNSIGNED NOT NULL DEFAULT 0,
    raw_payload JSON NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status_created (status, created_at),
    INDEX idx_phone (phone),
    INDEX idx_telegram_chat (telegram_chat_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS bot_sessions (
    chat_id BIGINT PRIMARY KEY,
    state VARCHAR(80) NOT NULL,
    payload JSON NOT NULL,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admin_magic_links (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL,
    token_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    UNIQUE KEY uniq_token_hash (token_hash)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS customer_cabinets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(160) NOT NULL,
    email VARCHAR(190) NOT NULL,
    phone VARCHAR(80) NULL,
    company VARCHAR(160) NULL,
    access_token_hash CHAR(64) NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'active',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_access_token_hash (access_token_hash),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cabinet_order_uploads (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cabinet_id INT UNSIGNED NOT NULL,
    title VARCHAR(180) NOT NULL,
    comment TEXT NULL,
    file_path VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_cabinet_created (cabinet_id, created_at),
    CONSTRAINT fk_uploads_cabinet FOREIGN KEY (cabinet_id)
        REFERENCES customer_cabinets(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
