<?php

namespace Core\ORM\Traits;

use Core\Exceptions\ORMMappingException;
use Core\ORM\Attributes\Column;
use Core\ORM\Services\PropertySerializationService;
use ReflectionClass;

trait PersistsModelsToDatabase
{
    /**
     * Snapshot of the model on retrieval from the DB or after saving,
     * used for diffing which columns have changed.
     *
     * Empty for a model that hasn't been retrieved or saved yet,
     * so all of its initialized columns count as changed.
     *
     * @var array<string,mixed>
     */
    private array $snapshot = [];

    /**
     * @throws ORMMappingException
     */
    protected function saveSnapshot(): void
    {
        $this->snapshot = $this->createSnapshot();
    }

    /**
     * Serializes every initialized #[Column] property into its column value.
     *
     * Serialized values are scalars or strings (objects, enums and arrays go through
     * their serializer), so they can be compared with `===` without the shared-reference
     * problem of storing objects. Uninitialized properties, such as `id` on a model
     * that hasn't been inserted yet, are skipped.
     *
     * @return array<string,mixed> Columns serialized as key => value pairs.
     *
     * @throws ORMMappingException
     */
    protected function createSnapshot(): array
    {
        $snapshot = [];
        $reflector = new ReflectionClass($this);

        foreach($reflector->getProperties() as $property) {
            if(! $property->getAttributes(Column::class) || $property->isStatic() || ! $property->isInitialized($this)) {
                continue;
            }

            $type = $property->getType();

            if(! $type) {
                throw ORMMappingException::missingTypeDeclaration($property->getName());
            }

            $snapshot[$property->getName()] = PropertySerializationService::serialize($type, $property->getValue($this));
        }

        return $snapshot;
    }

    /**
     * Columns that changed since the last snapshot, with their serialized values.
     *
     * @return array<string,mixed>
     *
     * @throws ORMMappingException
     */
    protected function getDiffSerialized(): array
    {
        $old = $this->snapshot;

        // `array_key_exists` instead of `$old[$column] ?? null`, otherwise a
        // column that is both new and null would compare equal and get skipped.
        return array_filter(
            $this->createSnapshot(),
            fn(mixed $value, string $column) => ! array_key_exists($column, $old) || $value !== $old[$column],
            ARRAY_FILTER_USE_BOTH,
        );
    }

    /**
     * @return string[] The changed columns.
     *
     * @throws ORMMappingException
     */
    private function getChangedColumns(): array
    {
        return array_keys($this->getDiffSerialized());
    }
}
