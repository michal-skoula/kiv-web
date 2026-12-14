<?php

namespace Core\ORM;

use Core\Exceptions\ORMException;
use Core\Exceptions\ORMMappingException;
use Core\Facades\App;
use Core\ORM\Attributes\Column;
use Core\ORM\Traits\FindsModels;
use Core\ORM\Traits\MapsRowToModel;
use Core\ORM\Traits\PersistsModelsToDatabase;
use PDOException;

abstract class Model
{
    // todo: implement row map caching, no reason to have it recompute per-row.
    use FindsModels;
    use MapsRowToModel;
    use PersistsModelsToDatabase;

    #[Column]
    final readonly public int $id;

    /**
     * Name of the table this model represents.
     *
     * @var string
     */
    protected static string $table;

    /**
     * Creates a new model instance from an object.
     *
     * Does not save to the database.
     *
     * @param array<string,mixed> $data
     *
     * @return static The created model instance.
     *
     * @throws ORMException
     */
    public static function new(array $data): static
    {
        $model = new static();

        try {
            self::mapRowToModel($model, $data);
        } catch (ORMMappingException $e) {
            throw ORMException::from($e, "Failed to create model: {$e->getMessage()}");
        }

        return $model;
    }

    /**
     * @inheritDoc
     *
     * @throws ORMException
     */
    public static function select(
        array      $columns = ['*'],
        bool       $distinct = false,
        ?string    $where = null,
        ?string    $groupBy = null,
        ?string    $orderBy = null,
        ?int       $limit = null,
        ?int       $offset = null
    ): array
    {
        $select = $distinct ? 'SELECT DISTINCT' : 'SELECT';
        $cols = implode(',', $columns);

        $query = implode(' ', array_filter([
            "{$select} {$cols} FROM", static::$table,
            $where ? "WHERE $where" : null,
            $groupBy ? "GROUP BY $groupBy" : null,
            $orderBy ? "ORDER BY $orderBy" : null,
            $limit ? "LIMIT $limit" : null,
            $offset ? "OFFSET $offset" : null,
        ]));

        $statement = App::db()->prepare($query);
        $statement->execute();
        $rows = $statement->fetchAll();

        /** @var static[] $models */
        $models = [];
        foreach($rows as $row) {
            $model = static::new($row);
            $model->saveSnapshot();
            $models[] = $model;
        }
        return $models;
    }

    /**
     * Runs an INSERT or UPDATE query on the database.
     *
     * @return void
     * @throws ORMException
     */
    public function save(): void
    {
        // ID can only be retrieved (readonly), therefore its absence
        // means that a Model instance was newly created.
        $isNew = !isset($this->id);
        $data = $this->getDiffSerialized();

        if($isNew) {
            $query = implode(' ', array_filter([
                'INSERT INTO', static::$table,
                '(', implode(', ', array_keys($data)), ')',
                'VALUES',
                '(', implode(', ', array_values($data)), ')',
                'RETURNING id'
            ]));
        }
        else {
            $rows = [];
            foreach($data as $column => $value) {
                $rows[] = sprintf("%s = %s", $column, $value);
            }

            $query = implode(' ', array_filter([
                'UPDATE', static::$table,
                'SET', implode(', ', $rows),
                "WHERE id = {$this->id}"
            ]));
        }

        try {
            $statement = App::db()->prepare($query);
            $statement->execute();

            // Set before the snapshot so that `id` is part of it and
            // doesn't show up as a changed column on the next `->save()`.
            if($isNew) {
                $this->id = (int) $statement->fetchColumn();
            }

            // Update the "before" to the values just saved, so that a second `->save()`
            // call in the same app lifecycle doesn't drift from the state in the DB.
            $this->saveSnapshot();

        } catch(PDOException $e) {
            throw ORMException::from($e, "Failed to persist model: {$e->getMessage()}");
        }
    }

    /**
     * @throws ORMException when the model isn't in the database.
     */
    public function delete(): void
    {
        if(!isset($this->id)) {
            throw new ORMException("Model hasn't been peristed to the database, nothing to delete.");
        }

        $statement = App::db()->prepare('DELETE FROM ? WHERE id = ?');
        $statement->execute([static::$table, $this->id]);
    }
}