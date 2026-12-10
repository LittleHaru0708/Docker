SET NAMES utf8mb4;
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(40) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    gems INT NOT NULL DEFAULT 1000,
    total_score INT NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL,
    rarity TINYINT NOT NULL,
    power INT NOT NULL,
    weight INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE user_characters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    character_id INT NOT NULL,
    obtained_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (character_id) REFERENCES characters(id)
) ENGINE=InnoDB;

CREATE TABLE teams (
    user_id INT NOT NULL,
    slot TINYINT NOT NULL,
    user_character_id INT NULL,
    PRIMARY KEY (user_id, slot),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (user_character_id) REFERENCES user_characters(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE battle_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    team_power INT NOT NULL,
    enemy_power INT NOT NULL,
    result VARCHAR(10) NOT NULL,
    score_gain INT NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE daily_rankings (
    ranking_date DATE NOT NULL,
    rank_no INT NOT NULL,
    user_id INT NOT NULL,
    username VARCHAR(40) NOT NULL,
    total_score INT NOT NULL,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (ranking_date, rank_no),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO characters (name, rarity, power, weight) VALUES
('炎の剣士', 5, 150, 5),
('蒼海の魔導士', 5, 140, 5),
('聖騎士', 4, 110, 15),
('森の弓使い', 4, 100, 20),
('見習い戦士', 3, 70, 25),
('薬草使い', 3, 60, 30);
