<?php

namespace Core\ORM\Traits;

use App\Models\Post;
use Core\Exceptions\ORMException;
use Core\Exceptions\ORMMappingException;
use Core\Facades\App;
use Core\ORM\Attributes\HasMany;
use Core\ORM\Attributes\RelationshipAttribute;
use Core\ORM\Data\RelationshipDetails;
use Core\ORM\Model;
use ReflectionAttribute;
use ReflectionClass;
use ReflectionException;

trait EagerLoadsModels
{
    /**
     * Eager-loads a related model.
     *
     * @param class-string<Model> $model
     * @param string $relationship Name of the model `$property` implementing {@see RelationshipAttribute}
     * @param string[] $columns Limit which columns are loaded.
     *
     * @return static
     *
     * @throws ORMException
     */
    public function load(string $model, string $relationship, array $columns = ['*']): static
    {
        // Nothing to load
        if($this->isEmpty()) {
            return $this;
        }

        $relation = $this->getRelationshipPropertyDetails($model,$relationship);
        $ids = implode(', ', $this->ids());
        $cols = implode(', ', $columns);

        $statement = App::db()->prepare(<<<SQL
        SELECT {$cols} 
        FROM {$relation->relatedModel::$table} 
        WHERE {$relation->foreignKey} IN ({$ids});
        SQL);

        $statement->execute();

        $relatedCollection = $relation->relatedModel::fromPdo($statement);

        return $this;
    }

    /**
     * @param class-string<Model> $model
     *
     * @return RelationshipDetails
     *
     * @throws ORMMappingException
     */
    private function getRelationshipPropertyDetails(string $model, string $relationship): RelationshipDetails
    {
        $reflector = new ReflectionClass(new $model);

        try {
            $property = $reflector->getProperty($relationship);
        } catch(ReflectionException) {
            throw ORMMappingException::propertyDoesntExist($relationship);
        }

        // IS_INSTANCEOF lets you check any descendant, not just the exact class-string.
        $attribute = $property->getAttributes(RelationshipAttribute::class, ReflectionAttribute::IS_INSTANCEOF);

        // ->getArguments() isn't associative it's a list of arguments in definition order
        return new RelationshipDetails(
            relationshipType: $attribute[0]->name,
            relatedModel: $attribute[0]->getArguments()[0],
            foreignKey: $attribute[0]->getArguments()[1],
        );
    }
}