<?php

namespace Core\ORM\Attributes;

use Attribute;

/**
 * The related model holds the foreign key pointing back at this one.
 *
 * One or many is read from the method's return type:
 * `#[HasChildren(Report::class, 'user_id')] public function reports(): array` (has many),
 * `#[HasChildren(Profile::class, 'user_id')] public function profile(): ?Profile` (has one).
 */
#[Attribute]
class HasChildren extends RelationshipAttribute {}
