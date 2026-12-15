<?php

namespace Core\ORM\Attributes;

use Attribute;

/**
 * This model holds the foreign key, pointing at exactly one related model.
 *
 * `#[Belongs(User::class, 'user_id')] public ?User $user` reads `posts.user_id` and loads that user.
 */
#[Attribute]
class Belongs extends RelationshipAttribute {}
