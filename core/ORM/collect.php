<?php

namespace Core\ORM;

/**
 * Collects an array of models.
 *
 * @template T of Model
 *
 * @param T[] $models The models to collect.
 *
 * @return ModelCollection<T>
 */
function collect(array $models): ModelCollection
{
    return ModelCollection::collect($models);
}