<?php

namespace Core\ORM\Services\Serializers;

use Core\ORM\Contracts\Serializer;

/**
 * Stores booleans as `0`/`1`. Without it, PDO binds `false` as an empty
 * string, which SQLite keeps as TEXT even in an INTEGER column.
 */
class BoolIntSerializer implements Serializer
{
    /**
     * @param bool $value
     */
    public static function serialize(mixed $value): int
    {
        return (int) $value;
    }

    public static function deserialize(int|string $value, string $class): bool
    {
        return (bool) $value;
    }
}
