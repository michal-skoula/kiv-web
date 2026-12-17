<?php

namespace Core\ORM\Traits;

use Core\Exceptions\ORMMappingException;
use Core\ORM\Attributes\Orm;
use Core\ORM\Contracts\Serializer;
use Core\ORM\Model;
use Core\ORM\Services\PropertySerializationService;
use Error;
use ReflectionClass;
use ReflectionException;
use ReflectionProperty;

trait MapsRowToModel
{
    /**
     * Caches all mappings resolved via reflection so each is only discovered once.
     *
     * @var array<class-string<Model>, array<string, class-string<Serializer>|null>> The
     * array key is the model's FQCN, and the value in associative array of #[Column]
     * properties and their serializer handler, or null if it's handled by PHP.
     *
     * todo: implement
     */
    private static array $mappingCache;

    /**
     * @param array<string, mixed> $data
     *
     * @throws ORMMappingException
     */
    protected static function mapRowToModel(Model $model, array $data): void
    {
        $reflector = new ReflectionClass($model);

        foreach($data as $column => $value)
        {
            try {
                $property = $reflector->getProperty($column);
            } catch(ReflectionException) {
                throw ORMMappingException::propertyDoesntExist($column);
            }

            self::castAndSetOrFail($model, $property, $value);
        }
    }

    /**
     * @throws ORMMappingException
     */
    private static function castAndSetOrFail(Model $model, ReflectionProperty $property, mixed $value): void
    {
        if(! $property->getAttributes(Orm::class)) {
            throw ORMMappingException::propertyNotAttributed($property->getName());
        }

        if($property->isStatic()) {
            throw ORMMappingException::propertyIsStatic($property->getName());
        }

        try {
            $type = $property->getType();

            if(! $type) {
                throw ORMMappingException::missingTypeDeclaration($property->getName());
            }

            // setRawValue instead of setValue, so property set hooks don't run when loading a row.
            // values from the DB are already in their final form, ex. the password hook would hash the stored hash again
            // and login would never match. hooks still run on every normal assignment in app code, ex. `$user->email = ...`.
            $property->setRawValue(
                $model,
                PropertySerializationService::deserialize($type, $value)
            );
        }
        catch(Error $e) {
            throw ORMMappingException::cannotCastType($value, $e);
        }
    }
}