<?php

namespace Core\ORM\Data;

use Core\ORM\Attributes\RelationshipAttribute;
use Core\ORM\Model;

/**
 * What a relationship property's attribute says, ex. `#[HasMany(Post::class, 'user_id')]`.
 */
final readonly class RelationshipDetails
{
    /**
     * @param class-string<RelationshipAttribute> $relationshipType Which relationship, ex. `HasMany::class`.
     * @param class-string<Model> $relatedModel The related model, ex. `Post::class`.
     * @param string $foreignKey Column holding the foreign key, ex. `user_id`.
     */
    public function __construct(
        public string $relationshipType,
        public string $relatedModel,
        public string $foreignKey,
    ) {}
}
