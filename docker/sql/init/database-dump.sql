-- Complete database initialization for a fresh PGT database.
SET NAMES utf8mb4;

CREATE TABLE `users` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `username` varchar(32) NOT NULL,
    `password_hash` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `role` enum('user', 'admin') NOT NULL DEFAULT 'user', 
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_username_unique` (`username`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `users` (`id`, `username`, `password_hash`, `email`, `role`) VALUES
    (1, 'jozko12', '$2y$10$bqfhL/VdDcC9SO9F9.NbuuAFbYn1i.iRgtqDnpG2qihoaz7IT9hMi', 'jozko12@example.test', 'user'),
    (2, 'tarzan_5', '$2y$10$lRv7/QCBZ4j0XfucFCOEUuCs20LR7o.zhU0Lm4cpHHYx854gLQbTK', 'tarzan_5@example.test', 'user'),
    (3, 'admin', '$2y$10$ATpSfLz6uKY.hgAXOl.7CeifdBmVcrZ5ncR5EiyeE4Tl1nuAN4Fem', 'admin@example.test', 'admin');

CREATE TABLE `collections` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `collections_user_unique` (`user_id`),
    CONSTRAINT `collections_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `collections` (`id`, `user_id`) VALUES (1, 1), (2, 2), (3, 3);

CREATE TABLE `collection_game` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `collection_id` int(11) NOT NULL,
    `game_id` int(11) NOT NULL,
    `platform` int(11) NOT NULL,
    `ownership` enum('physical', 'digital') NOT NULL,
    `status` enum('completed', 'playing', 'on_hold', 'dropped', 'plan_to_play') NOT NULL,
    `rating` int(11) NOT NULL DEFAULT 0,
    `notes` varchar(32) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `collection_game_unique` (`collection_id`, `game_id`),
    KEY `collection_game_game_fk` (`game_id`),
    CONSTRAINT `collection_game_collection_fk` FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `collection_game_game_fk` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `collection_game` (`collection_id`, `game_id`, `platform`, `ownership`, `status`, `rating`, `notes`) VALUES
    (1, 1, 5, 'physical', 'plan_to_play', 0, NULL),
    (1, 2, 5, 'physical', 'plan_to_play', 0, NULL),
    (1, 3, 5, 'physical', 'plan_to_play', 0, NULL),
    (1, 4, 5, 'physical', 'plan_to_play', 0, NULL),
    (1, 5, 5, 'digital', 'plan_to_play', 0, NULL),
    (2, 7, 5, 'digital', 'plan_to_play', 0, NULL),
    (2, 8, 5, 'physical', 'plan_to_play', 0, NULL),
    (2, 9, 5, 'physical', 'plan_to_play', 0, NULL),
    (2, 10, 5, 'physical', 'plan_to_play', 0, NULL),
    (2, 11, 5, 'digital', 'plan_to_play', 0, NULL),
    (3, 12, 5, 'digital', 'plan_to_play', 0, NULL),
    (3, 13, 5, 'physical', 'plan_to_play', 0, NULL),
    (3, 14, 5, 'physical', 'plan_to_play', 0, NULL),
    (3, 15, 5, 'physical', 'plan_to_play', 0, NULL),
    (3, 16, 5, 'physical', 'plan_to_play', 0, NULL);