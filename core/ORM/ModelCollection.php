<?php

namespace Core\ORM;

use App\Models\Post;
use Core\Exceptions\ORMException;
use Core\Facades\App;
use Core\ORM\Attributes\RelationshipAttribute;
use Core\ORM\Traits\EagerLoadsModels;
use PhpParser\Node\Expr\AssignOp\Mod;

/**
 * @template T of Model
 */
final class ModelCollection
{
    use EagerLoadsModels;

    /**
     * @var array<int, T> $models Models keyed by their id.
     */
    private array $models;

    /**
     * @param T[] $models
     *
     * @return self
     */
    public static function collect(array $models): self
    {
        $collection = new self();

        foreach ($models as $model) {
            $collection->models[$model->id] = $model;
        }

        return $collection;
    }



    public function isEmpty(): bool
    {
        return empty($this->models);
    }

    public function count(): int
    {
        return count($this->models);
    }

    /**
     * @return int[]
     */
    public function ids(): array
    {
        return array_keys($this->models);
    }

    /**
     * @return T[]
     */
    public function models(): array
    {
        return array_values($this->models);
    }

    /**
     * @param int $id
     *
     * @return T
     */
    public function pop(int $id): Model
    {
        $model = $this->models[$id];
        unset($this->models[$id]);
        return $model;
    }
}