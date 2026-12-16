<?php

namespace Core\ORM;

use Core\Contracts\Arrayable;
use Core\Exceptions\ORMException;
use Core\Exceptions\ORMMappingException;
use Core\Facades\App;
use Core\ORM\Attributes\ORM;
use Core\ORM\Traits\AutoSetsCreatedAt;
use Core\ORM\Traits\FindsModels;
use Core\ORM\Traits\MapsRowToModel;
use Core\ORM\Traits\PersistsModelsToDatabase;
use Core\ORM\Traits\ResolvesRelationships;
use PDOException;
use ReflectionProperty;

abstract class Model implements Arrayable
{
    // todo: implement row map caching, no reason to have it recompute per-row.
    use FindsModels;
    use MapsRowToModel;
    use PersistsModelsToDatabase;
    use ResolvesRelationships;
    use AutoSetsCreatedAt;

    /**
     * The primary key.
     */
    #[ORM]
    final readonly public int $id;

    /**
     * Name of the table this model represents.
     *
     * @var string
     */
    public static string $table;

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
        ?int       $offset = null,
        array      $bindings = [],
        array      $with = [],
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
        $statement->execute($bindings);
        $rows = $statement->fetchAll();

        /** @var static[] $models */
        $models = [];
        foreach($rows as $row) {
            $model = static::new($row);
            $model->saveSnapshot();
            $models[] = $model;
        }

        if($with) {
            static::loadEagerly($models, $with);
        }

        return $models;
    }

    /**
     * The model with the lowest id, or null if the table is empty.
     *
     * @param list<string> $columns
     *
     * @throws ORMException
     */
    public static function first(array $columns = ['*']): ?static
    {
        return static::select(columns: $columns, orderBy: 'id ASC', limit: 1)[0] ?? null;
    }

    /**
     * The model with the highest id, or null if the table is empty.
     *
     * @param list<string> $columns
     *
     * @throws ORMException
     */
    public static function latest(array $columns = ['*']): ?static
    {
        return static::select(columns: $columns, orderBy: 'id DESC', limit: 1)[0] ?? null;
    }

    /**
     * Every row of the table, ordered by id.
     *
     * @param list<string> $columns
     * @param list<string> $with Relationship methods to eager-load, ex. `['reports']`.
     *
     * @return static[]
     *
     * @throws ORMException
     */
    public static function all(array $columns = ['*'], array $with = []): array
    {
        return static::select(columns: $columns, orderBy: 'id ASC', with: $with);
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

        if($isNew) {
            $this->setCreatedAtTimestampIfMissing();
        }

        $data = $this->diffSerialized();

        // Nothing changed since the last snapshot, so there's nothing to write.
        if(! $isNew && $data === []) {
            return;
        }

        if($isNew) {
            // quote-escaping had a lot of edge-cases, so i opted to let PDO handle it instead.
            // this produces the right amount of question marks for the values being inserted.
            $questionMarks = $data
                |> count(...)
                |> (fn(int $cnt) => str_repeat('?,', $cnt))
                |> (fn(string $qMarks) => rtrim($qMarks, characters: ','));
            $query = implode(' ', [
                'INSERT INTO', static::$table,
                '(', implode(', ', array_keys($data)), ')',
                'VALUES',
                "($questionMarks)",
                'RETURNING id',
            ]);
            $params = array_values($data);
        }
        else {
            $assignments = array_map(fn(string $column) => "$column = ?", array_keys($data));

            $query = implode(' ', [
                'UPDATE', static::$table,
                'SET', implode(', ', $assignments),
                'WHERE id = ?',
            ]);
            $params = [...array_values($data), $this->id];
        }

        try {
            $statement = App::db()->prepare($query);
            $statement->execute($params);

            // Set before the snapshot so that `id` is part of it and
            // doesn't show up as a changed column on the next `->save()`.
            if($isNew) {
                $this->id = (int) $statement->fetchColumn();
            }

            // Update the "before" to the values just saved, so that a second `->save()`
            // call in the same app lifecycle doesn't drift from the state in the DB.
            $this->saveSnapshot();

        } catch(PDOException $e) {
            throw ORMException::from($e, "Failed to persist model: {$e->getMessage()}\nQuery: $query");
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

        // Table names can't be bound as parameters, only values can.
        $query = 'DELETE FROM ' . static::$table . ' WHERE id = ?';

        try {
            $statement = App::db()->prepare($query);
            $statement->execute([$this->id]);
        } catch(PDOException $e) {
            throw ORMException::from($e, "Failed to delete model: {$e->getMessage()}\nQuery: $query");
        }
    }

    /**
     * Public columns in database format, the same shape `Model::new()` takes.
     *
     * @return array<string,mixed>
     *
     * @throws ORMMappingException
     */
    public function toArray(): array
    {
        $array = [];

        foreach($this->createSnapshot() as $column => $value) {
            $property = new ReflectionProperty($this, $column);

            if($property->isPublic()) {
                $array[$column] = $value;
            }
        }

        return $array;
    }
}
