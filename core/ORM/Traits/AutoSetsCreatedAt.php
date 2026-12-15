<?php

namespace Core\ORM\Traits;

use DateTimeImmutable;
use ReflectionProperty;

/**
 * Fills a model's `createdAt` column with the current time when first inserted.
 */
trait AutoSetsCreatedAt
{
    public const string COLUMN = 'created_at';

    /**
     * Sets `createdAt` to now, if the model has that property and it isn't set yet.
     *
     * Called by `save()` right before an INSERT.
     */
    protected function setCreatedAtTimestampIfMissing(): void
    {
        if(! property_exists($this, self::COLUMN)) {
            return;
        }

        $property = new ReflectionProperty($this, self::COLUMN);

        // Already set by hand, ex. when importing older rows.
        if($property->isInitialized($this)) {
            return;
        }

        // Through reflection, because `createdAt` can be readonly.
        $property->setValue($this, new DateTimeImmutable());
    }
}
