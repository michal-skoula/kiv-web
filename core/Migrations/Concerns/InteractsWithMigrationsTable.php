<?php

namespace Core\Migrations\Concerns;

use PDO;
use PDOException;
use Core\Exceptions\MigrationException;
use Core\Facades\App;
use Core\Migrations\Enums\Direction;

trait InteractsWithMigrationsTable
{
    public static function migrationTableExists(): bool
    {
        $statement = App::db()->prepare("select name from sqlite_schema where type = 'table' and name = 'migrations'");
        $statement->execute();

        return count($statement->fetchAll()) === 1;
    }

    /**
     * @param string $sqlExtra Additional SQL conditions that go after `from migrations`.
     * @return array
     */
    private static function getExecutedMigrations(string $sqlExtra = ''): array
    {
        $statement = App::db()->prepare("SELECT migration from migrations {$sqlExtra}");
        $statement->execute();
        return $statement->fetchAll(PDO::FETCH_COLUMN);
    }

    private static function getCurrentBatchNumber(): int
    {
        $statement = App::db()->prepare("select max(batch) from migrations");
        $statement->execute();

        /** @var int|null $batchNo Null when the table is empty. */
        $batchNo = $statement->fetchAll(PDO::FETCH_COLUMN)[0];

        return (int)$batchNo;
    }

    /**
     * Runs a given SQL query with an accompanying update to the migrations table.
     *
     * @param string $migration Migration file name, as stored in the migrations table.
     * @param string $statement SQL statement.
     * @param int $batch The current batch number for UP. Irrelevant for DOWN.
     * @param Direction $direction
     *
     * @return void
     *
     * @throws MigrationException
     */
    private static function executeAsMigration(string $migration, string $statement, int $batch, Direction $direction): void
    {
        $db = App::db();
        try {
            $db->beginTransaction();
            $db->exec($statement);

            if($direction === Direction::UP) {
                $db->prepare('insert into migrations (migration, batch) values (?, ?)')
                    ->execute([$migration, $batch]);
            }
            else {
                $db->prepare('delete from migrations where migration = ?')
                    ->execute([$migration]);
            }
            $db->commit();
        }
        catch (PDOException $e) {
            $db->rollBack();
            $verb = match($direction) {
                Direction::DOWN => "roll back",
                Direction::UP => "execute",
            };
            throw MigrationException::from($e, "Failed to {$verb} migration: {$e->getMessage()}");
        }

    }
}