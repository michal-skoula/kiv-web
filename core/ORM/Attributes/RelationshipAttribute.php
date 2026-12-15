<?php

namespace Core\ORM\Attributes;

use Core\ORM\Model;

abstract class RelationshipAttribute
{
    /**
     * @param class-string<Model> $relatedModel
     * @param string $foreignKey
     */
    public function __construct(
        public string $relatedModel,
        public string $foreignKey,
    ) {}
}