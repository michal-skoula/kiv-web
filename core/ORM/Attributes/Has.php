<?php

namespace Core\ORM\Attributes;

use Attribute;

/**
 * The related model holds the foreign key pointing back at this one.
 *
 * One or many is read from the property's type:
 * `#[Has(Post::class, 'user_id')] public array $posts` (has many),
 * `#[Has(Profile::class, 'user_id')] public ?Profile $profile` (has one).
 */
#[Attribute]
class Has extends RelationshipAttribute {}
