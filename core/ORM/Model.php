<?php

namespace Core\ORM;

use Core\Exceptions\ORMException;
use Core\Exceptions\ORMMappingException;
use Core\Facades\App;
use Core\ORM\Attributes\Column;
use Core\ORM\Traits\FindsModels;
use Core\ORM\Traits\MapsRowToModel;

abstract class Model
{
    // todo: implement row map caching, no reason to have it recompute per-row.
    use MapsRowToModel;
    use FindsModels;

    #[Column]
    public readonly int $id;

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
            self::mapRowToModel($model, $row);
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
            $models[] = static::new($row);
        }
        return $models;
    }

    /**
     * Runs an INSERT or UPDATE query on the database.
     *
     * @return void
     */
    public function save(): void
    {
        // ID can only be retrieved (readonly), therefore its absence
        // means that a Model instance was newly created.
        $isNew = !isset($this->id);

        $query = $isNew
            ? implode(' ', array_filter([
                'INSERT INTO', static::$table,
                '(', implode(', ', array_keys($data)), ')',
                'VALUES',
                '(', implode(', ', array_values($data)), ')'
            ]))
            : implode(' ', array_filter([
                'UPDATE', static::$table,
                'SET',
                implode(' = ', )
            ]));



        $query = implode(' ', array_filter([
            'INSERT INTO', static::$table,
        ]));
    }
}