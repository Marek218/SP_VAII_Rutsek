CREATE TABLE IF NOT EXISTS `collection_game`
(
    `id`          int(11) NOT NULL AUTO_INCREMENT,
    `collection_id` int(11) NOT NULL,
    `game_id`      int(11) NOT NULL,
    `platform`     int(11) NOT NULL,
    `ownership`    enum('physical', 'digital') NOT NULL,
    `status`       enum('completed', 'playing', 'on_hold', 'dropped', 'plan_to_play') NOT NULL,
    `rating`       int(11) NOT NULL DEFAULT 0,
    `notes`        varchar(32) DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `collection_game_unique` (`collection_id`, `game_id`),
    CONSTRAINT `collection_game_collection_fk`
        FOREIGN KEY (`collection_id`) REFERENCES `collections` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `collection_game_game_fk`
        FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
);