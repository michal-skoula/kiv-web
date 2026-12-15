<?php

namespace Core\ORM\Attributes;

use Attribute;

/**
 * This model holds the foreign key, pointing at exactly one related model.
 *
 * `#[BelongsTo(User::class, 'user_id')] public function user(): User` reads `reports.user_id` and loads that user.
 */
#[Attribute]
class BelongsTo extends RelationshipAttribute {}
