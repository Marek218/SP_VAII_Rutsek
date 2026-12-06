CREATE TABLE IF NOT EXISTS `users`
(
    `id`            int(11)                NOT NULL AUTO_INCREMENT,
    `username`      varchar(32)            NOT NULL,
    `password_hash` varchar(255)           NOT NULL,
    `email`         varchar(255)           NOT NULL,
    `role`          enum ('user', 'admin') NOT NULL DEFAULT 'user',
    `created_at`    timestamp              NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_username_unique` (`username`),
    UNIQUE KEY `users_email_unique` (`email`)
);
