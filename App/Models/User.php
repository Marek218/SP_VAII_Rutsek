<?php

namespace App\Models;

use Exception;
use Framework\DB\Connection;
use PDO;
use PDOException;
use Throwable;

class User
{
    /**
     * @throws Exception
     */
    public static function findByUsername(string $username): ?array
    {
        $statement = Connection::getInstance()->prepare(
            'SELECT `id`, `username`, `password_hash`, `email`, `role`, `created_at` FROM `users` WHERE `username` = ?'
        );
        $statement->execute([$username]);
        $user = $statement->fetch(PDO::FETCH_ASSOC);

        return null === $user ? null : $user;
    }

    public static function create(string $username, string $email, string $password): bool
    {
        $connection = Connection::getInstance();
        $connection->beginTransaction();

        try {
            $statement = $connection->prepare(
                'INSERT INTO `users` (`username`, `password_hash`, `email`, `role`) VALUES (?, ?, ?, \'user\')'
            );
            $statement->execute([$username, password_hash($password, PASSWORD_DEFAULT), $email]);

            $collection = $connection->prepare('INSERT INTO `collections` (`user_id`) VALUES (?)');
            $collection->execute([$connection->lastInsertId()]);

            $connection->commit();
            return true;
        } catch (PDOException $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            if ($exception->getCode() === '23000') {
                return false;
            }

            throw $exception;
        } catch (Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            throw $exception;
        }
    }
}
